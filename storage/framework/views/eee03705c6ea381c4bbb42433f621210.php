<?php $__env->startSection('title', 'Riwayat Pinjaman'); ?>
<?php $__env->startSection('page-title', 'Arsip Sirkulasi'); ?>
<?php $__env->startSection('page-subtitle', 'Rekam jejak aktivitas literasi dan transaksi buku Anda'); ?>

<?php $__env->startSection('sidebar-nav'); ?>
    <?php echo $__env->make('user._sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8">

    
    <div class="flex justify-center mb-8">
        <form method="GET" action="<?php echo e(route('user.loans.index')); ?>" class="flex w-full max-w-3xl gap-2">
            <div class="flex-1 relative group">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                       placeholder="Cari Judul Buku..."
                       class="w-full bg-[#aab7c4]/90 border-none rounded-lg py-3 px-6 text-slate-800 font-bold placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-[#00b4ff] transition-all">
            </div>
            
            <div class="flex gap-2">
                <select name="status" class="bg-[#aab7c4]/90 border-none rounded-lg py-3 px-6 text-slate-800 font-black uppercase text-[10px] tracking-widest focus:outline-none focus:ring-2 focus:ring-[#00b4ff] cursor-pointer">
                    <option value="">Status</option>
                    <option value="borrowed" <?php echo e(request('status') == 'borrowed' ? 'selected' : ''); ?>>Dipinjam</option>
                    <option value="returned" <?php echo e(request('status') == 'returned' ? 'selected' : ''); ?>>Kembali</option>
                </select>

                <button type="submit" class="bg-[#2e7d32] hover:bg-[#1b5e20] text-white px-10 py-3 rounded-lg font-black uppercase tracking-widest text-[11px] shadow-lg transition-all active:scale-95">
                    Filter
                </button>

                <?php if(request('search') || request('status')): ?>
                <a href="<?php echo e(route('user.loans.index')); ?>" class="bg-[#d32f2f] hover:bg-[#b71c1c] text-white w-12 flex items-center justify-center rounded-lg shadow-lg active:scale-95 transition-all">
                    <i class="fas fa-times"></i>
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    
    <div class="bg-white dark:bg-dark-card rounded-3xl shadow-sm dark:shadow-dark-soft border border-slate-100 dark:border-dark-border/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#00b4ff] text-white uppercase text-[11px] font-black tracking-tight">
                        <th class="px-8 py-4">Koleksi Buku</th>
                        <th class="px-8 py-4 text-center border-l border-white/20">Tgl Pinjam</th>
                        <th class="px-8 py-4 text-center border-l border-white/20">Tgl Kembali</th>
                        <th class="px-8 py-4 text-center border-l border-white/20">Status</th>
                        <th class="px-8 py-4 text-right border-l border-white/20">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-dark-border/10">
                    <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="group hover:bg-slate-50/50 dark:hover:bg-white/5 transition-colors">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-14 rounded-lg overflow-hidden shadow-md flex-shrink-0 bg-slate-100 dark:bg-dark border border-slate-100 dark:border-dark-border/20">
                                    <?php if($loan->book->cover): ?>
                                        <img src="<?php echo e(asset('storage/'.$loan->book->cover)); ?>" alt="" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                                            <i class="fas fa-book"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-tight line-clamp-1 truncate max-w-[200px]"><?php echo e($loan->book->title); ?></h4>
                                    <p class="text-[10px] font-bold text-slate-400 dark:text-gray-500 italic"><?php echo e($loan->book->author); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="text-[10px] font-black text-slate-600 dark:text-gray-400 uppercase tracking-tighter"><?php echo e($loan->loan_date->format('d M Y')); ?></span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="text-[10px] font-black text-slate-600 dark:text-gray-400 uppercase tracking-tighter">
                                <?php echo e($loan->return_date ? $loan->return_date->format('d M Y') : '-'); ?>

                            </span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <?php if($loan->status === 'borrowed'): ?>
                                <span class="px-3 py-1 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-[9px] font-black uppercase tracking-widest rounded-lg border border-blue-100 dark:border-blue-800/30">
                                    Dipinjam
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 text-[9px] font-black uppercase tracking-widest rounded-lg border border-emerald-100 dark:border-emerald-800/30">
                                    Kembali
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-8 py-5 text-right font-mono font-black text-[11px] <?php echo e($loan->fine > 0 ? 'text-red-500' : 'text-slate-300 dark:text-gray-700'); ?>">
                            <?php echo e($loan->fine > 0 ? 'Rp '.number_format($loan->fine, 0, ',', '.') : 'Rp 0'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <i class="fas fa-folder-open text-slate-200 text-4xl mb-2"></i>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tidak ada catatan sirkulasi ditemukan</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <?php if($loans instanceof \Illuminate\Pagination\LengthAwarePaginator): ?>
    <div class="pb-8">
        <?php echo e($loans->links()); ?>

    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\OneDrive\Desktop\perpustakaan-digital\resources\views/user/loans/index.blade.php ENDPATH**/ ?>