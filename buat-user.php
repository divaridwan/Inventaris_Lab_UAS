<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
\App\Models\User::where('email','admin@example.com')->delete();
\App\Models\User::create(['name'=>'Admin','email'=>'admin@example.com','password'=>'password']);
echo "BERHASIL BIKIN USER\n";
