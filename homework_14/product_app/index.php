<?php
declare(strict_types=1);

require __DIR__ . '/app/core/Security.php';
App\Core\Security::sendHeaders();

header('Location: public/index.php', true, 302);
exit;
