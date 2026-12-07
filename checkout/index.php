<?php
// Keep the original checkout screen and browser cart. Its submit handler calls place-order.php.
header('Location: ../index.php#checkout');
exit;
