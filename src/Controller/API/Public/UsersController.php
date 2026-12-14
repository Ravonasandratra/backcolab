<?php

namespace App\Controller\API\Public;

use App\DTO\Users\NewUserDTO;
use App\DTO\Users\PasswordUserResetDTO;
use App\DTO\Users\VerifyUserOtpDTO;
use App\Entity\Profil;
use App\Entity\User;
use App\Event\MailingVerificationEvent;
use App\Repository\ProfilRepository;
use App\Repository\TokenPasswordResetRepository;
use App\Repository\UserRepository;
use App\Service\ServiceGenerateOtp;
use App\Service\ServiceManagerOtp;
use App\Service\ServiceTokenPasswordReset;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use libphonenumber\PhoneNumberUtil;
use Liip\ImagineBundle\Imagine\Cache\CacheManager;
use LongitudeOne\Spatial\PHP\Types\Geography\Point;
use App\Repository\WorkRepository;
use Gesdinet\JWTRefreshTokenBundle\Generator\RefreshTokenGeneratorInterface;
use Gesdinet\JWTRefreshTokenBundle\Model\RefreshTokenManagerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/public/user')]
final class UsersController extends AbstractController
{
    public function __construct(private readonly CacheManager $cache) {}

    #[Route('/{id}', name: 'api_users_show', methods: ['GET'], requirements: ["id" => "\d+"])]
    public function index(
        User $user,
        WorkRepository $workRepository): JsonResponse
    {
        $user->getAvatar() ? $user->setAvatar($this->cache->getBrowserPath("/media/avatar/" . $user->getAvatar(), "avatar")) : null;

        $works = $workRepository->findBy(["provider" => $user->getProfil(), "status" => "loaded"]);

        $tasks = [];
        if(count($works) > 0) {
            foreach($works as $work) {
                $estimatedAt = $work->getEstimatedAt();
                $beginAt = $work->getBeginAt() ?? $work->getCreatedAt();
                $dayPassed = $work->getBeginAt() ? $work->getBeginAt()->diff(new DateTimeImmutable())->days : $work->getCreatedAt()->diff(new DateTimeImmutable())->days;
                $totalDay = $work->getBeginAt() ? $work->getBeginAt()->diff($estimatedAt)->days : $work->getCreatedAt()->diff($estimatedAt)->days;
                $daysOver = $totalDay - $dayPassed < 0 ? $dayPassed - $totalDay : null;
                $task = [
                    "estimated_at" => $estimatedAt,
                    "begin_at" => $beginAt,
                    "days_passed" => $dayPassed,
                    "total_day" => $totalDay,
                    "days_overs" => $daysOver,
                    "id" => $work->getId()
                ];
                $tasks[] = $task;
            }
        }

        return $this->json([
            "user" => $user,
            "tasks" => $tasks
        ], 200, [], [
            "groups" => ["user.show", "user.listing"]
        ]);
    }

    #[Route('/all', name: 'api_users_listing', methods: ['GET'])]
    public function listingUser(
        UserRepository $userRepository,
        Request $request,
    ): JsonResponse {
        $domaine = $request->query->get("domaine");

        $category = $request->query->get("category");
        $subCategory = $request->query->get("subCategory");
        $search = $request->query->get('search');
        $page = $request->query->getInt("page", 1);
        $limit = 10;

        /** @var User $currentUser */
        $currentUser = $this->getUser();
        $currentId = $currentUser ? $currentUser->getId() : null;

        // dd($domaine, $category, $subCategory, $search, $page, $limit);

        if ($page < 1) {
            $page = 1;
        };
        if ($subCategory) {
            $domaine = $category = null;
        }

        if (!$subCategory && $category) {
            $domaine = null;
        };

        $users = $userRepository->listingUserWhithFilter(domain: $domaine, category: $category, subCategory: $subCategory, page: $page, lim: $limit, currentUser: $currentId, search: $search);
        
        return $this->json($users, 200, [], [
            "groups" => ["user.listing"],
            "limit" => $limit,
            "currentpage" => (int)$page
        ]);
    }

    #[Route('/near', name: 'api_users_near_listing', methods: ['GET'])]
    public function listingNearUser(
        UserRepository $userRepository,
        Request $request,
    ): JsonResponse {
        $positionLat = (float)$request->query->get("lat");
        $positionLon = (float)$request->query->get("lon");
        $radius = $request->query->getInt("radius", 1000);
        $page = $request->query->getInt("page", 1);
        $limit = 10;

        /** @var User $currentUser */
        $currentUser = $this->getUser();
        $point = new Point($positionLon, $positionLat);
        $point->setSrid(4326);
        $currentId = $currentUser ? $currentUser->getId() : null;

        $data = $userRepository->findNearByUser(position: $point, userId: $currentId, radius: $radius, page: $page, limit: $limit);
        return $this->json(
            $data
            , 200, [], [
                "groups" => ["user.listing"],
                "limit" => $limit,
                "currentpage" => (int)$page
            ]);
    }

    #[Route('/create', name: 'api_users_create', methods: ['POST'])]
    public function postUser(
        #[MapRequestPayload()]
        NewUserDTO $newUser,
        EntityManagerInterface $entityManager,
        ServiceManagerOtp $managerOtp,
        EventDispatcherInterface $eventDispatcher,
        UserPasswordHasherInterface $hasher,
    ): JsonResponse {

        $profil = new Profil();
        $user = new User();

        $user->setEmail($newUser->email);
        $user->setFirstname($newUser->firstname);
        $user->setLastname($newUser->lastname);
        $user->setIsDemanded($newUser->isDemanded);
        $user->setPhone($newUser->phone);
        $user->setDescription($newUser->description);
        $user->setPassword($hasher->hashPassword($user, $newUser->password));
        $user->setIsVerified(false);
        $user->setIsClient(true);
        $user->setLevel(1);

        $entityManager->persist($user);
        $entityManager->flush();

        $profil->setUser($user);
        $entityManager->persist($profil);
        $entityManager->flush();
        $code = $managerOtp->create($profil);

        try {
            $eventDispatcher->dispatch(new MailingVerificationEvent([
                "code" => $code,
                "to" => $user->getEmail()
            ])
        );
        } catch (\Exception $e) {
            return $this->json(["refus" => "Votre email ou numero de tèlèphon n' existe pas"], 422);
        }

        return $this->json($profil, 200);
    }

    #[Route('/{id}/otp/verify', name: 'api_users_opt_verify', methods: ['POST'])]
    public function verify(
        #[MapRequestPayload]
        VerifyUserOtpDTO $verify,
        Profil $profil,
        ServiceGenerateOtp $generateOtp,
        EntityManagerInterface $entityManager,
        ServiceTokenPasswordReset $serviceToken,
        JWTTokenManagerInterface $jwtToken,
        RefreshTokenGeneratorInterface $refreshTokenGenerator,
        RefreshTokenManagerInterface $refreshTokenManager
    ): JsonResponse {
        /** @var User|null $currentUser */
        $currentUser = $this->getUser();

        $user = $profil->getUser();

        $otp = $profil->getVerificationOtp()->first();

        if (!$otp) {
            return $this->json([
                'success' => false,
                'message' => 'Aucun code de validation disponible.',
            ], 404);
        }

        // Vérifier que le compte existe.
        if (!$user) {
            return $this->json([
                'success' => false,
                'message' => 'Utilisateur introuvable.',
            ], 404);
        }

        // Un utilisateur connecté ne peut pas valider le profil d'un autre.
        if (
            $currentUser instanceof User
            && $currentUser->getId() !== $user->getId()
        ) {
            return $this->json([
                'success' => false,
                'message' => 'Vous ne pouvez pas modifier ce profil.',
            ], 403);
        }

        // Vérifier l'expiration et le nombre de tentatives.
        if (
            $otp->getExpiredAt() <= new DateTimeImmutable()
            || $otp->getAttempts() >= 3
        ) {
            return $this->json([
                'success' => false,
                'message' => 'Le code de validation n’est plus disponible.',
            ], 422);
        }

        // Vérifier le code OTP.
        if (!$generateOtp->verifyCode(
            $otp->getSecret(),
            $verify->code
        )) {
            $otp->setAttempts($otp->getAttempts() + 1);
            $entityManager->flush();

            $remaining = max(0, 3 - $otp->getAttempts());

            return $this->json([
                'success' => false,
                'message' => 'Code incorrect.',
                'remainingAttempts' => $remaining,
            ], 422);
        }

        // CAS 1 : mot de passe oublié.
        // Fonctionne que l'utilisateur soit connecté ou non.
        if ($otp->isChangePassword()) {
            $resetToken = $serviceToken->generateToken($user->getId());

            $entityManager->remove($otp);
            $entityManager->flush();

            return $this->json([
                'token' => $resetToken,
                "id" => $profil->getId()
            ], 200);
        }

        // CAS 2 : création de compte.
        // un compte déjà vérifié.
        if ($user->isVerified()) {
            return $this->json([
                'success' => false,
                'message' => 'Ce compte est déjà vérifié.',
            ], 422);
        }

        $user->setIsVerified(true);
        $entityManager->persist($user);
        $entityManager->remove($otp);
        $entityManager->flush();

        $refresh = $refreshTokenGenerator->createForUserWithTtl($user, 2592000);
        $refreshTokenManager->save($refresh);

        return $this->json([
            'refresh_token' => $refresh->getRefreshToken(),
            'token_jwt' => $jwtToken->create($user),
        ], 200);
    }

    #[Route('/{id}/otp/regenerate', name: 'api_users_opt_regenerate', methods: ['GET'])]
    public function regenerate(
        Profil $profil,
        ServiceManagerOtp $managerOtp,
        EventDispatcherInterface $eventDispatcher
        ): JsonResponse 
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();
        $user = $profil->getUser();

        $otp = $profil->getVerificationOtp();

        if(!$otp[0]) {
            return $this->json(["refus" => "OOPS, Page introuvable"], 404);
        }

        if($currentUser && $currentUser->getId() != $user->getId()){
            return $this->json(["refus" => "Vous ne pouvez modifier cette profil"], 401);
        }

        

        $code = $managerOtp->create($profil);


        try {
            $eventDispatcher->dispatch(new MailingVerificationEvent([
                "code" => $code,
                "to" => $user->getEmail()
            ])
        );
        } catch (\Exception $e) {
            return $this->json(["refus" => "Votre email ou numero de tèlèphon n' existe pas"], 422);
        }

        return $this->json(["succes" => true, "id" => $profil->getId()], 200);
    }
    #[Route("/identity", name: "api_users_search", methods: ["POST"])]
    public function searchAcount(
        Request $request, 
        UserRepository $userRepository, 
        ServiceManagerOtp $managerOtp, 
        EventDispatcherInterface $eventDispatcher,
        ProfilRepository $profilRepository,
        ): JsonResponse
    {

        $identity = $request->getPayload()->get("identity") ?? "";
    
        $user = $userRepository->searchAccout($identity);

        if(!$user) {
            return $this->json(["refus" => "Aucun compte correspondant à votre identifient"], 404);
        }
        
        $profil = $profilRepository->findOneBy(["user"=>$user["id"]]);

        $code = $managerOtp->create($profil);
        
        $eventDispatcher->dispatch(new MailingVerificationEvent(["to" => $user["email"], "code" => $code]));

        return $this->json(["user" => $user, "id_profil" => $profil->getId()]);
    }

    #[Route("/{id}/resetpassword", name: "api_user_resetpassword", methods:["POST"])]
    public function ResetPassword(
        #[MapRequestPayload()]
        PasswordUserResetDTO $passwordUser,
        Profil $profil,
        UserRepository $userRepository,
        Request $request,
        TokenPasswordResetRepository $tokenPassword,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $hasher,
        JWTTokenManagerInterface $jWTToken,
        RefreshTokenManagerInterface $refreshTokenManager,
        RefreshTokenGeneratorInterface $refreshTokenGenerator
    ): JsonResponse
    {

        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $user = $profil->getUser();

        $token = $request->headers->get("X-Reset-Token");
        $resetToken = $tokenPassword->findOneBy(["hashToken" => hash("sha256", $token)]);

        if(!$resetToken) {
            return $this->json(["refus" => "Acces non autorisé"], 401);
        }

        $entityManager->remove($resetToken);

        if($resetToken->getUser() != $user->getId()) {
            return $this->json(["refus" => "Acces non autorisé"], 401);
        }
        
        if($resetToken->getExpiredAt() >= new DateTimeImmutable() || $resetToken->getUsedAt()) {
            return $this->json(["refus" => "Acces non autorisé ou temp de validation expiré"], 401);
        }

        $userRepository->upgradePassword($user, $hasher->hashPassword($user, $passwordUser->confirmedPassword));

        if($currentUser) {
            return $this->json(["success" => true], 200);
        }

        $refreshToken = $refreshTokenGenerator->createForUserWithTtl($user, 2592000);
        $refreshTokenManager->save($refreshToken);

        return $this->json(
            [
                "refresh_token" => $refreshToken->getRefreshToken(),
                "token_jwt" => $jWTToken->create($user)
            ],
            200
        );
    }

    #[Route("/phone", name: "phone", methods: ["GET"])]
    public function phone() {
        $phone = PhoneNumberUtil::getInstance();

        dd($phone->parse("261349037823", "MG"));
    }
}
