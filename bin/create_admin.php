<?php // php bin/create_admin.php [user] [password]  (défaut : admin / admin123, compte de test)
require __DIR__.'/../src/bootstrap.php';
Db::pdo()->prepare('REPLACE INTO admins(username,password_hash) VALUES(?,?)')->execute([$argv[1]??'admin',password_hash($argv[2]??'admin123',PASSWORD_DEFAULT)]);
echo "OK\n";
