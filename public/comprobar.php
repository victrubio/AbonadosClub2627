<?php

if (extension_loaded('pdo_mysql')) {
    echo 'La extensión pdo_mysql está habilitada.';
} else {
    echo 'La extensión pdo_mysql NO está habilitada.';
}