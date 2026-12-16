<?php

namespace src\app\service;

use src\app\model\User;
use src\app\repository\UserRepository;
use Symfony\Component\Yaml\Yaml;

class UserService{
    private UserRepository $userRepository;
    private string $baseUrl;
    public function __construct(){
        $this->userRepository = new UserRepository();
        $this->baseUrl = Yaml::parseFile(dirname(__DIR__, 3) . '/config/mail.yaml')['app']['base_url'];
    }

    public function inviteUser(User $user): string{
        $token = bin2hex(random_bytes(32));
        $user->setPassword(password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT));
        $user->setResetToken($token);
        $user->setResetTokenExpiresAt(new \DateTime('+24 hours'));

        $this->userRepository->save($user);
        return $this->baseUrl . '/set-password?token=' . $token;
    }

    public function resetUserPassword(User $user):string{
        $token = bin2hex(random_bytes(32));
        $user->setResetToken($token);
        $user->setResetTokenExpiresAt(new \DateTime('+24 hours'));
        $this->userRepository->updateResetToken($user);
        return $this->baseUrl. '/reset-password?token='. $token;
    }
    
    public function isTokenValid(string $token): bool{
        $user = $this->userRepository->getUserByResetToken($token);
        if (!$user || !$user->getResetTokenExpiresAt()) {
            return false;
        }
        return $user->getResetTokenExpiresAt() > new \DateTime();
    }

    public function setNewPassword(string $token, string $plainPassword): bool{
        $user = $this->userRepository->getUserByResetToken($token);
        if (!$user || !$this->isTokenValid($token)) {
            return false;
        }
        $newHash = password_hash($plainPassword, PASSWORD_DEFAULT);
        return $this->userRepository->updatePasswordAndClearToken($user->getId(), $newHash);
    }
}
