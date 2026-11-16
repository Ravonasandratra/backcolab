<?php

namespace App\Controller\API\Private\Task;

use App\DTO\Task\NewTaskDTO;
use App\DTO\Task\StatusTaskDTO;
use App\Entity\User;
use App\Entity\Work;
use App\Entity\WorkTasks;
use App\Repository\WorkTasksRepository;
use App\Security\Voter\WorkTasksVoter;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/private/task')]
#[IsGranted("IS_AUTHENTICATED_FULLY")]
final class WorkTaskController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('/{id}/new', name: 'api_task_new', methods: ['POST'])]
    #[IsGranted(WorkTasksVoter::CREATE_TASK, subject: "work")]
    public function new(
        Work $work,
        Request $request,
        ValidatorInterface $validator
        ): JsonResponse
    {

        $payload = json_decode($request->getContent(), true) ?? [];

        $rawTasks = $payload['tasks'] ?? [];

        if (is_string($rawTasks)) {
            $taskList = json_decode($rawTasks, true) ?? [];
        } else {
            $taskList = $rawTasks;
        }

        if (empty($taskList)) {
            return $this->json([
                'violations' => [
                    ['propertyPath' => 'tasks', 'title' => 'Aucune tâche fournie.']
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        foreach ($taskList as $item) {

            $taskDTO = new NewTaskDTO();
            $taskDTO->title = $item["title"];
            $taskDTO->days = $item["days"];
            $errors = $validator->validate($taskDTO);

            if (count($errors) > 0) {
                $violations = [];
                foreach ($errors as $error) {
                    $violations[] = [
                        'propertyPath' => $error->getPropertyPath(),
                        'title' => $error->getMessage(),
                    ];
                }
                return $this->json(['violations' => $violations], Response::HTTP_BAD_REQUEST);
            }
            $days = "+". $item["days"] . " days";
            $task = new WorkTasks();
            $task->setTitle($item["title"]);
            $task->setCreatedAt(new DateTimeImmutable());
            $task->setEstimatedAt(new DateTimeImmutable($days));
            $task->setWork($work);
            $task->setStatus("to do");

            $this->entityManager->persist($task);
        }
        $this->entityManager->flush();
        return $this->json(["success" => true], 200);
    }

    #[Route('/{id}/edit', name: 'api_task_edit', methods: ['POST'])]
    #[IsGranted(WorkTasksVoter::EDIT_TASK, subject: "workTask")]
    public function edit(
        #[MapRequestPayload("json", [ "groups" => "task.postable" ])]
        NewTaskDTO $newTask,
        WorkTasks $workTask
        ): JsonResponse
    {
        $workTask->setTitle($newTask->title);
        $days = "+ $newTask->days days";
        $newEstimated = $workTask->getCreatedAt()->modify($days);

        $workTask->setEstimatedAt($newEstimated);

        $this->entityManager->persist($workTask);
        $this->entityManager->flush();
        return $this->json(["success" => true], 200);
    }

    #[Route('/{id}', name: 'api_task_delete', methods: ['POST'])]
    #[IsGranted(WorkTasksVoter::DELETE_TASK, subject: "workTask")]
    public function delete(WorkTasks $workTask, WorkTasksRepository $workTasksRepository): JsonResponse
    {
        $work = $workTask->getWork();
        $tasks = $workTasksRepository->findBy(["work" => $work->getId()]);
        $days = $work->getBeginAt() ? $work->getBeginAt()->diff($work->getEstimatedAt()) : $work->getCreatedAt()->diff($work->getEstimatedAt());

        if(count($tasks) - 1 > 0) {
            $day = ceil($days->days / (count($tasks) - 1));

            foreach ($tasks as $task) {
                $task->setEstimatedAt($task->getEstimatedAt()->modify("+$day days"));
                $this->entityManager->persist($task);
            }
        }

        $this->entityManager->remove($workTask);
        $this->entityManager->flush();
        return $this->json(["success" => true], 200);
    }

    #[Route("/{id}/status",name: 'api_task_validation', methods: ["POST"])]
    #[IsGranted(WorkTasksVoter::VALIDATION_TASK, subject: "workTask")]
    public function status(
        #[MapRequestPayload("json", ["groups" => "workstatus.postable"])]
        StatusTaskDTO $statusTask,
        WorkTasks $workTask,
        WorkTasksRepository $workTasksRepository
    ): JsonResponse {

        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $work = $workTask->getWork();
        $status = $statusTask->statusTask;
        // 2. Vérification : aucun changement nécessaire
        if ($status === $workTask->getStatus()) {
            return $this->json([
                "id" => $workTask->getId(),
                "status" => $workTask->getStatus(),
                "work_status" => $work->getStatus(),
                "messages" => "La tâche possède déjà ce statut."
            ], 200);
        }

        // 3. Récupération des tâches du travail
        $tasks = $workTasksRepository->findBy([
            "work" => $work
        ]);

        // 4. Vérification de l'exclusivité des tâches en cours
        if ($status === "loaded") {
            foreach ($tasks as $task) {
                if (
                    $task->getId() !== $workTask->getId()
                    && $task->getStatus() === "loaded"
                ) {
                    return $this->json([
                        "messages" => "Une autre tâche est déjà en cours. Terminez ou suspendez-la avant de continuer."
                    ], 422);
                }
            }
        }

        $now = new \DateTimeImmutable();

        // 5. Modification de la tâche
        $workTask->setCheckFor($currentUser->getProfil());
        $workTask->setStatus($status);

        switch ($status) {

            case "loaded":

                if ($workTask->getBeginAt() === null) {
                    $workTask->setBeginAt($now);
                }

                $workTask->setFinishedAt(null);
                $work->setFinishedAt(null);

                if ($work->getBeginAt() === null) {
                    $work->setBeginAt($now);
                }

                break;

            case "suspended":

                // On conserve beginAt pour garder l'historique.
                $workTask->setFinishedAt(null);
                $work->setFinishedAt(null);

                break;

            case "finished":

                if ($workTask->getBeginAt() === null) {
                    $workTask->setBeginAt($now);
                }

                $workTask->setFinishedAt($now);

                break;

            case "to do":

                // Réinitialisation de la tâche
                $workTask->setBeginAt(null);
                $workTask->setFinishedAt(null);

                break;
        }

        // 6. Recalcul du statut global du travail
        // La tâche actuelle est déjà modifiée dans Doctrine.
        $totalTasks = count($tasks);

        $finishedCount = 0;
        $suspendedCount = 0;
        $loadedCount = 0;
        $todoCount = 0;

        foreach ($tasks as $task) {

            switch ($task->getStatus()) {

                case "finished":
                    $finishedCount++;
                    break;

                case "suspended":
                    $suspendedCount++;
                    break;

                case "loaded":
                    $loadedCount++;
                    break;

                case "to do":
                    $todoCount++;
                    break;
            }
        }

        // 7. Détermination du statut global
        if ($totalTasks > 0 && $finishedCount === $totalTasks) {

            // Toutes les tâches sont terminées
            $work->setStatus("finished");
            $work->setFinishedAt($now);

        } elseif ($loadedCount > 0) {

            // Une tâche est en cours
            $work->setStatus("loaded");
            $work->setFinishedAt(null);

        } elseif ($suspendedCount > 0) {

            // Aucune tâche en cours, mais au moins une suspendue.
            // Le travail global est donc considéré comme suspendu.
            $work->setStatus("suspended");
            $work->setFinishedAt(null);

        } else {

            // Aucune tâche en cours ou suspendue.
            // Il reste des tâches à faire.
            $work->setStatus("to do");
            $work->setFinishedAt(null);
        }

        // Si le travail est entièrement remis à faire,
        // son début est également réinitialisé.
        if ($todoCount === $totalTasks && $totalTasks > 0) {
            $work->setBeginAt(null);
        }

        // 8. Enregistrement
        $this->entityManager->persist($workTask);
        $this->entityManager->persist($work);
        $this->entityManager->flush();

        // 9. Réponse API
        $messages = [
            "loaded" => "Début de la tâche : " . $workTask->getTitle(),
            "suspended" => "La tâche a été suspendue.",
            "finished" => "La tâche a été terminée.",
            "to do" => "La tâche a été remise en attente."
        ];

        return $this->json([
            "id" => $workTask->getId(),
            "status" => $workTask->getStatus(),
            "work_status" => $work->getStatus(),
            "begin_at" => $workTask->getBeginAt()?->format(\DateTimeInterface::ATOM),
            "finished_at" => $workTask->getFinishedAt()?->format(\DateTimeInterface::ATOM),
            "messages" => $messages[$status]
        ], 200);
    }

}
