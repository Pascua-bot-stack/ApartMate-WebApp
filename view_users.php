<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

echo "\n=== REGISTERED USERS ===\n\n";

$users = App\User::select('id', 'name', 'email', 'role_id', 'created_at')->orderBy('created_at', 'desc')->get();

if ($users->count() > 0) {
    printf("%-5s | %-25s | %-30s | %-10s | %-19s\n", "ID", "Name", "Email", "Role", "Registered");
    echo str_repeat("-", 95) . "\n";
    
    foreach ($users as $user) {
        $role = $user->role_id == 1 ? 'Admin' : ($user->role_id == 2 ? 'Landlord' : 'Renter');
        $registered = $user->created_at->format('Y-m-d H:i:s');
        printf("%-5s | %-25s | %-30s | %-10s | %-19s\n", 
            $user->id, 
            substr($user->name, 0, 25), 
            substr($user->email, 0, 30), 
            $role, 
            $registered
        );
    }
    
    echo "\nTotal Users: " . $users->count() . "\n\n";
    
    // Summary by role
    $admins = $users->where('role_id', 1)->count();
    $landlords = $users->where('role_id', 2)->count();
    $renters = $users->where('role_id', 3)->count();
    
    echo "Summary:\n";
    echo "  - Admins: " . $admins . "\n";
    echo "  - Landlords: " . $landlords . "\n";
    echo "  - Renters: " . $renters . "\n\n";
} else {
    echo "No users found in the database.\n\n";
}

