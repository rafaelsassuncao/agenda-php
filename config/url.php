<?php

  // Escapa dados do usuário antes de mostrar na tela (evita XSS)
  function e($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
  }

  $BASE_URL = "http://" . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI'] . '?') . '/';