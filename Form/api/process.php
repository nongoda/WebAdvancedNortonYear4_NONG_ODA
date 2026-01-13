<?php
if(isset($_POST['username'])){
}
$firstName = htmlspecialchars(strval($_POST['firstName']));
$lastName = htmlspecialchars(strval($_POST['lastName']));
$phone = htmlspecialchars(strval($_POST['phone']));
$password = htmlspecialchars(strval($_POST['password']));
$confirmPassword = htmlspecialchars(strval($_POST['confirmPassword']));

echo json_encode([
    'result' => true,
    'firstName' => $firstName,
    'lastName' => $lastName,
    'phone' => $phone,
    'password' => $password,
    'confirmPassword' => $confirmPassword,
]);