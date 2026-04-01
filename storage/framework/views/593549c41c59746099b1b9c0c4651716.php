<?php
    $role = auth()->user()->role;
    $sections = [];
    $bottomItems = [];

    // Dashboard section for both Admin and Petugas
    $sections[] = [
        'title' => 'MENU',
        'items' => [
            ['name' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'fa-th-large'],
        ]
    ];

    // Data section for both
    $sections[] = [
        'title' => 'DATA',
        'items' => [
            ['name' => 'Buku', 'route' => 'admin.books.index', 'icon' => 'fa-book-open'],
            ['name' => 'Kategori', 'route' => 'admin.categories.index', 'icon' => 'fa-tags'],
            ['name' => 'Anggota', 'route' => 'admin.users.index', 'icon' => 'fa-user-friends'],
        ]
    ];

    // Transaction section for both
    $sections[] = [
        'title' => 'TRANSAKSI',
        'items' => [
            ['name' => 'Peminjaman', 'route' => 'admin.loans.index', 'icon' => 'fa-file-invoice'],
            ['name' => 'Pengembalian', 'route' => 'admin.loans.returns', 'icon' => 'fa-shopping-cart'],
            ['name' => 'Denda', 'route' => 'admin.loans.fines', 'icon' => 'fa-university'],
        ]
    ];

    // Reports and Settings for Admin (Kepala) only
    if ($role === 'admin') {
        $sections[] = [
            'title' => 'ADMINISTRASI',
            'items' => [
                ['name' => 'Laporan', 'route' => 'admin.reports.index', 'icon' => 'fa-file-alt'],
                ['name' => 'Pengaturan', 'route' => 'admin.settings.index', 'icon' => 'fa-cog'],
            ]
        ];
    }
?>

<aside class="fixed inset-y-0 left-0 z-50 w-80 bg-[#00bcd4] text-white transform -translate-x-full md:relative md:translate-x-0 flex-shrink-0 transition-all duration-300 shadow-xl overflow-y-auto custom-scrollbar" id="adminSidebar">
    <div class="flex flex-col p-6 min-h-full">
        
        <div class="flex items-center gap-2 mb-10 px-2">
            <div class="bg-white rounded-lg p-1.5 w-8 h-8 flex items-center justify-center shadow-lg flex-shrink-0">
                <?php if(isset($appSettings['app_logo']) && $appSettings['app_logo']): ?>
                    <img src="<?php echo e(asset('storage/' . $appSettings['app_logo']) . '?v=' . time()); ?>" alt="Logo" class="w-full h-full object-cover rounded-sm">
                <?php else: ?>
                    <i class="fas fa-book-reader text-[#00bcd4] text-sm"></i>
                <?php endif; ?>
            </div>
            <div class="leading-none">
                <h1 class="text-[10px] font-black uppercase tracking-tight text-white">
                    <?php echo str_replace(' ', '<br>', $appSettings['app_name'] ?? 'Perpustakaan<br>Digital'); ?>

                </h1>
            </div>
        </div>

        
        <div class="flex flex-col items-center mb-10 px-2">
            <div class="relative">
                <div class="absolute inset-0 bg-white/20 rounded-full blur-sm"></div>
                <?php if(auth()->user()->avatar): ?>
                    <img class="relative w-16 h-16 rounded-full border-2 border-white/50 shadow-xl object-cover"
                         src="<?php echo e(asset('storage/' . auth()->user()->avatar) . '?v=' . time()); ?>" 
                         alt="Admin Avatar">
                <?php else: ?>
                    <div class="relative w-16 h-16 rounded-full border-2 border-white/50 bg-white shadow-xl flex items-center justify-center text-[#00bcd4] font-black text-xl">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    </div>
                <?php endif; ?>
            </div>
            <div class="mt-3 text-center">
                <h2 class="text-sm font-black tracking-tight text-white capitalize leading-none"><?php echo e(auth()->user()->name); ?></h2>
                <p class="text-[9px] font-bold text-white/80 uppercase tracking-widest mt-1"><?php echo e(auth()->user()->role_label); ?></p>
            </div>
        </div>

        
        <nav class="flex-1 space-y-6 overflow-y-auto custom-scrollbar -mr-2 pr-2">
            <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="space-y-2">
                    <p class="px-4 text-[9px] font-black text-white/60 uppercase tracking-[0.2em]">— <?php echo e($section['title']); ?> —</p>
                    <div class="space-y-1">
                        <?php $__currentLoopData = $section['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $isActive = request()->routeIs($item['route'].'*'); ?>
                            <a href="<?php echo e(route($item['route'])); ?>" 
                               class="flex items-center gap-4 px-4 py-2 transition-all duration-200 group
                               <?php echo e($isActive 
                                  ? 'bg-white text-slate-900 rounded-lg shadow-lg' 
                                  : 'text-white hover:bg-white/10 rounded-lg'); ?>">
                                <i class="fas <?php echo e($item['icon']); ?> text-xs w-5 text-center <?php echo e($isActive ? 'text-slate-900' : 'text-white/70 group-hover:text-white'); ?>"></i>
                                <span class="text-[11px] font-bold tracking-tight"><?php echo e($item['name']); ?></span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        
        <div class="mt-auto space-y-3 pt-6 border-t border-white/10 text-center">
            <p class="text-[9px] font-black text-white/60 uppercase tracking-[0.2em] mb-2">— AKUN —</p>
            <?php $__currentLoopData = $bottomItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $isActive = request()->routeIs($item['route'].'*'); ?>
                <a href="<?php echo e(route($item['route'])); ?>" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-xl transition-all duration-200 group
                   <?php echo e($isActive 
                      ? 'bg-white text-slate-800 shadow-md' 
                      : 'bg-white/20 text-white hover:bg-white/30 truncate'); ?>">
                    <i class="fas <?php echo e($item['icon']); ?> text-sm w-5 text-center <?php echo e($isActive ? 'text-slate-800' : 'text-white'); ?>"></i>
                    <span class="text-xs font-bold tracking-tight"><?php echo e($item['name']); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <form action="<?php echo e(route('logout')); ?>" method="POST" class="px-6">
                <?php echo csrf_field(); ?>
                <button type="submit" 
                        class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white transition-all shadow-lg shadow-red-900/20 active:scale-95">
                    <i class="fas fa-sign-out-alt text-xs"></i>
                    <span class="text-xs font-black tracking-tight">Keluar Sistem</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<style>
    /* Custom Scrollbar for Sidebar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 3px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.2);
    }
</style>
<?php /**PATH C:\Users\ASUS\OneDrive\Desktop\perpustakaan-digital\resources\views/components/admin/sidebar.blade.php ENDPATH**/ ?>