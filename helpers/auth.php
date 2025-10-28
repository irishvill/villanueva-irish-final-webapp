<?php
session_start();

function require_role($role) {
  if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
    header("Location: ../index.php");
    exit;
  }
}

function require_login() {
  if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
  }
}
