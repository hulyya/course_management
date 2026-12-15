<?php
namespace src\app\model;
use DateTime;
class User {
    private ?int $id;
    private bool $state;
    private string $firstname;
    private string $lastname;
    private string $email;
    private string $password_hash;
    private string $role;
    private Company $company;
    private ?string $resetToken;
    private ?DateTime $resetTokenExpiresAt;

    function __construct(bool $state, string $firstname, string $lastname, string $email, string $password_hash, string $role, Company $company, ?string $resetToken = null, ?DateTime $resetTokenExpiresAt = null, ?int $id = null) {
        $this->id = $id;
        $this->state = $state;
        $this->firstname = $firstname;
        $this->lastname = $lastname;
        $this->email = $email;
        $this->password_hash = $password_hash;
        $this->role = $role;
        $this->company = $company;
        $this->resetToken = $resetToken;
        $this->resetTokenExpiresAt = $resetTokenExpiresAt;
    }   

    public function toArray(): array {
        return [
            'id' => $this->id,
            'state' => $this->state,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'email' => $this->email,
            'password_hash' => $this->password_hash,
            'role' => $this->role,
            'company' => $this->company->toArray(),
            'resetToken' => $this->resetToken,
            'resetTokenExpiresAt' => $this->resetTokenExpiresAt
        ];  
    }

    public function getId(): ?int {
        return $this->id;
    }
    public function getState(): bool {
        return $this->state;
    }
    public function getFirstname(): string {
        return $this->firstname;
    }
    public function getLastname(): string {
        return $this->lastname;
    }
    public function getEmail(): string {
        return $this->email;
    }
    public function getPassword(): string {
        return $this->password_hash;
    }
    public function getRole(): string {
        return $this->role;
    }
    public function getCompany(): Company {
        return $this->company;
    }
    public function getResetToken():?String{
        return $this->resetToken;
    }
    public function getResetTokenExpiresAt():?DateTime{
        return $this->resetTokenExpiresAt;
    }
    
    public function setState(bool $state): void {
        $this->state = $state;
    }   
    public function setFirstname(string $firstname): void {
        $this->firstname = $firstname;
    }
    public function setLastname(string $lastname): void {
        $this->lastname = $lastname;
    }
    public function setEmail(string $email): void {
        $this->email = $email;
    }
    public function setPassword(string $password_hash): void {
        $this->password_hash = $password_hash;
    }   
    public function setRole(string $role): void {
        $this->role = $role;
    }
    public function setCompany(Company $company): void {
        $this->company = $company;
    }   
    public function setResetToken(string $resetToken):void{
        $this->resetToken = $resetToken;
    }
    public function setResetTokenExpiresAt(DateTime $resetTokenExpiresAt):void{
        $this->resetTokenExpiresAt = $resetTokenExpiresAt;
    }
}
?>