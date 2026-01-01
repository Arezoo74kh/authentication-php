<?php

function isUserExists($email = null ,$phone = null): bool{
    global $pdo;
    $sql = "SELECT * FROM `users` WHERE `email` = :email OR `phone` = :phone;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email ?? '','phone' =>$phone ?? '']);
    $result = $stmt->fetch(PDO::FETCH_OBJ);
    return $result ? true : false;
}

function createUser(array $userData): bool{
    global $pdo;
    $sql = "INSERT INTO `users` (name,email,phone) VALUES (:name,:email,:phone)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => $userData['name'],':email' => $userData['email'],':phone' => $userData['phone']]);
    return $stmt->rowCount() ? true : false;
}

# token generate

function createLoginToken():array{
    global $pdo;
    $hash = bin2hex(random_bytes(8));
    $token = rand(100000,999999);
    $expired_at = time() + 600;
    $sql = 'INSERT INTO `tokens` (token,hash,expired_at) VALUES (:token,:hash,:expired_at);';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':token' => $token,':hash' => $hash, ':expired_at' => date("Y-m-d H:i:s",$expired_at)]);
    return [
        'token' => $token,
        'hash' => $hash
    ];

}

function isAliveToken(string $hash):bool{
    $record = findTokenByHash($hash);
    if(!$record)
        return false;
    return strtotime($record->expired_at) > time() + 120;
}

function findTokenByHash(string $hash): object|bool{
    global $pdo;
    $sql = "SELECT * FROM `tokens` WHERE `hash` = :hash;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':hash' => $hash]);
    return $stmt->fetch(PDO::FETCH_OBJ);
}

function sendTokenByMail(string $email,string|int $token):bool{
    global $phpmailer;
    $phpmailer->addAddress($email);
    $phpmailer->Subject = 'Auth Verify Token';
    $phpmailer->Body = 'Your token is :' . $token;
    return $phpmailer->send();
}

# verify

# set login session