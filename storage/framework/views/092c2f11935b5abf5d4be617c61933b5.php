
<div class="space-y-2">
    <p class="px-4 text-[9px] font-black text-white/60 uppercase tracking-[0.2em]">— MENU UTAMA —</p>
    <div class="space-y-1">
        <?php $isActive = request()->routeIs('user.dashboard'); ?>
        <a href="<?php echo e(route('user.dashboard')); ?>" 
           class="flex items-center gap-4 px-4 py-2 transition-all duration-200 group
           <?php echo e($isActive ? 'bg-white text-slate-900 rounded-lg shadow-lg' : 'text-white hover:bg-white/10 rounded-lg'); ?>">
            <i class="fas fa-th-large text-xs w-5 text-center <?php echo e($isActive ? 'text-slate-900' : 'text-white/70 group-hover:text-white'); ?>"></i>
            <span class="text-[11px] font-bold tracking-tight">Dashboard</span>
        </a>
    </div>
</div>


<div class="space-y-2">
    <p class="px-4 text-[9px] font-black text-white/60 uppercase tracking-[0.2em]">— PERPUSTAKAAN —</p>
    <div class="space-y-1">
        <?php
            $libMenus = [
                ['name' => 'Katalog Buku', 'route' => 'user.books.index', 'icon' => 'fa-book'],
                ['name' => 'Peminjaman Saya', 'route' => 'user.loans.active', 'icon' => 'fa-book-reader'],
                ['name' => 'Riwayat', 'route' => 'user.loans.index', 'icon' => 'fa-history'],
                ['name' => 'Denda', 'route' => 'user.loans.fines', 'icon' => 'fa-wallet'],
                ['name' => 'Wishlist', 'route' => 'user.wishlist', 'icon' => 'fa-heart'],
            ];
        ?>

        <?php $__currentLoopData = $libMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $isActive = request()->routeIs($menu['route'].'*'); ?>
            <a href="<?php echo e(route($menu['route'])); ?>" 
               class="flex items-center gap-4 px-4 py-2 transition-all duration-200 group
               <?php echo e($isActive ? 'bg-white text-slate-900 rounded-lg shadow-lg' : 'text-white hover:bg-white/10 rounded-lg'); ?>">
                <i class="fas <?php echo e($menu['icon']); ?> text-xs w-5 text-center <?php echo e($isActive ? 'text-slate-900' : 'text-white/70 group-hover:text-white'); ?>"></i>
                <span class="text-[11px] font-bold tracking-tight"><?php echo e($menu['name']); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>


<div class="space-y-2">
    <p class="px-4 text-[9px] font-black text-white/60 uppercase tracking-[0.2em]">— AKUN —</p>
    <div class="space-y-1">
        <?php $isActive = request()->routeIs('user.profile.*'); ?>
        <a href="<?php echo e(route('user.profile.edit')); ?>" 
           class="flex items-center gap-4 px-4 py-2 transition-all duration-200 group
           <?php echo e($isActive ? 'bg-white text-slate-900 rounded-lg shadow-lg' : 'text-white hover:bg-white/10 rounded-lg'); ?>">
            <i class="fas fa-user-circle text-xs w-5 text-center <?php echo e($isActive ? 'text-slate-900' : 'text-white/70 group-hover:text-white'); ?>"></i>
            <span class="text-[11px] font-bold tracking-tight">Profil Saya</span>
        </a>

        <form action="<?php echo e(route('logout')); ?>" method="POST" class="w-full">
            <?php echo csrf_field(); ?>
            <button type="submit" class="w-full flex items-center gap-4 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl transition-all duration-200 group shadow-lg shadow-red-900/20 active:scale-95 border border-white/10">
                <i class="fas fa-sign-out-alt text-xs w-5 text-center text-white"></i>
                <span class="text-[11px] font-black uppercase tracking-widest leading-none">Keluar</span>
            </button>
        </form>
    </div>
</div>
<?php /**PATH C:\Users\ASUS\OneDrive\Desktop\perpustakaan-digital\resources\views/user/_sidebar.blade.php ENDPATH**/ ?>