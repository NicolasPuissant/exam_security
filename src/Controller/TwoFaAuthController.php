<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\TotpFormType;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TwoFaAuthController extends AbstractController
{
//    public function verifyTotp($code)
//    {
//        if ($code)
//    }
    #[Route('/2fa-register/{userId}', name: 'app_2fa_register')]
    public function twoFaRegister(int $userId, UserRepository $userRepository): Response
    {
        /** @var User $user */
        $user = $userRepository->findOneBy(['id' => $userId]);

        $form = $this->createForm(TotpFormType::class);

        $hash = hash_hmac('sha1', time()/30, $user->getTotpSecret());

        $totp = substr($hash,strlen($hash) - 6, 6);


        $URI = 'otpauth://totp/MonApp:'.$user->getEmail().'?secret='.$totp.'&issuer=MonApp';

        $qrCodeUri = 'https://api.qrserver.com/v1/create-qr-code/?data='.$URI.'&size=200x200';

        return $this->render('2_fa_auth/index.html.twig', [
            'QRURI' => $qrCodeUri,
            'form' => $form,
        ]);
    }
}
