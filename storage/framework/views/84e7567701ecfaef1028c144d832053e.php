<?php $__env->startSection('title', $book->title); ?>
<?php $__env->startSection('page-title', 'Detail Koleksi'); ?>
<?php $__env->startSection('page-subtitle', 'Informasi lengkap dan ketersediaan buku'); ?>

<?php $__env->startSection('sidebar-nav'); ?>
    <?php echo $__env->make('user._sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto space-y-6">

    <a href="<?php echo e(route('user.books.index')); ?>" class="inline-flex items-center gap-2 text-sm text-slate-500 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition font-bold uppercase tracking-widest text-[10px]">
        <i class="fas fa-arrow-left"></i> Kembali ke Katalog Utama
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        
        <div class="space-y-6">
            
            <div class="bg-white dark:bg-dark-card rounded-2xl shadow-xl dark:shadow-dark-soft border border-slate-100 dark:border-dark-border/20 overflow-hidden ring-4 ring-white dark:ring-dark shadow-2xl">
                <?php if($book->cover): ?>
                    <img src="<?php echo e(asset('storage/'.$book->cover)); ?>" alt="<?php echo e($book->title); ?>" class="w-full object-cover aspect-[3/4]">
                <?php else: ?>
                    <div class="w-full aspect-[3/4] flex flex-col items-center justify-center gap-4" style="background:linear-gradient(135deg,<?php echo e($book->category->color); ?>33,<?php echo e($book->category->color); ?>66)">
                        <i class="fas fa-book text-6xl text-white opacity-50"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest text-white opacity-70">Sampul Khas</span>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="space-y-3">
                <?php if($book->pdf_file): ?>
                <a href="<?php echo e(route('user.books.read', $book)); ?>"
                   class="w-full flex items-center justify-center gap-3 bg-[#00b4ff] hover:bg-[#0096d6] text-white px-5 py-4 rounded-2xl text-xs font-black uppercase tracking-widest transition shadow-lg active:scale-95">
                    <i class="fas fa-book-open text-lg"></i> Baca Versi Digital
                </a>
                <?php endif; ?>

                <?php if($userLoan): ?>
                    <div class="w-full flex flex-col items-center justify-center gap-1 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/30 px-5 py-4 rounded-2xl text-xs font-black uppercase tracking-widest">
                        <div class="flex items-center gap-2"><i class="fas fa-circle-check"></i> Sedang Dipinjam</div>
                        <span class="text-[9px] opacity-70 font-bold italic lowercase italic tracking-normal">Batas Kembali: <?php echo e($userLoan->due_date->format('d M Y')); ?></span>
                    </div>
                <?php elseif(auth()->user()->activeLoans()->count() >= 3): ?>
                    <div class="w-full flex flex-col items-center justify-center gap-1 bg-amber-50 dark:bg-amber-950/20 text-amber-700 dark:text-amber-500 border border-amber-100 dark:border-amber-900/30 px-5 py-4 rounded-2xl text-xs font-black uppercase tracking-widest">
                        <div class="flex items-center gap-2"><i class="fas fa-exclamation-triangle"></i> Batas Pinjam Tercapai</div>
                        <span class="text-[9px] opacity-70 font-bold italic lowercase italic tracking-normal">Maksimal 3 buku aktif</span>
                    </div>
                <?php elseif($book->isAvailable()): ?>
                    <form action="<?php echo e(route('user.books.borrow', $book)); ?>" method="POST"
                          onsubmit="return confirm('Konfirmasi meminjam buku ini selama 7 hari?')">
                        <?php echo csrf_field(); ?>
                        <button class="w-full flex items-center justify-center gap-3 bg-slate-800 dark:bg-white dark:text-dark hover:bg-slate-700 dark:hover:bg-gray-100 text-white px-5 py-4 rounded-2xl text-xs font-black uppercase tracking-widest transition shadow-xl active:scale-95">
                            <i class="fas fa-hand-holding"></i> Ajukan Pinjaman
                        </button>
                    </form>
                <?php else: ?>
                    <div class="w-full flex items-center justify-center gap-3 bg-red-50 dark:bg-red-950/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-900/30 px-5 py-4 rounded-2xl text-xs font-black uppercase tracking-widest">
                        <i class="fas fa-ban"></i> Persediaan Habis
                    </div>
                <?php endif; ?>

                
                <form action="<?php echo e(route('user.books.wishlist', $book)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button class="w-full flex items-center justify-center gap-3 <?php echo e($isWishlisted ? 'bg-pink-50 dark:bg-pink-950/20 text-pink-600 dark:text-pink-400 border border-pink-200 dark:border-pink-900/30' : 'bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border/20 text-slate-400 dark:text-gray-600 hover:text-pink-600 dark:hover:text-pink-400 hover:bg-pink-50 dark:hover:bg-pink-950/20 transition'); ?> px-5 py-3 rounded-2xl text-xs font-black uppercase tracking-widest shadow-sm active:scale-95">
                        <i class="fas fa-heart <?php echo e($isWishlisted ? 'text-pink-500' : ''); ?>"></i>
                        <?php echo e($isWishlisted ? 'Hapus Wishlist' : 'Tambah Wishlist'); ?>

                    </button>
                </form>
            </div>

            
            <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm dark:shadow-dark-soft border border-slate-100 dark:border-dark-border/20 p-6 space-y-4">
                <h4 class="text-[10px] font-black text-slate-400 dark:text-gray-600 uppercase tracking-widest mb-4">Spesifikasi Teknis</h4>
                
                <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-50 dark:border-dark-border/10">
                    <span class="font-bold text-slate-400 dark:text-gray-500 uppercase tracking-tighter">Kategori</span>
                    <span class="font-black text-slate-800 dark:text-white uppercase tracking-tighter"><?php echo e($book->category->name); ?></span>
                </div>
                <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-50 dark:border-dark-border/10">
                    <span class="font-bold text-slate-400 dark:text-gray-500 uppercase tracking-tighter">Tahun Rilis</span>
                    <span class="font-black text-slate-800 dark:text-white"><?php echo e($book->year ?: 'N/A'); ?></span>
                </div>
                <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-50 dark:border-dark-border/10">
                    <span class="font-bold text-slate-400 dark:text-gray-500 uppercase tracking-tighter">Penerbit</span>
                    <span class="font-black text-slate-800 dark:text-white uppercase tracking-tighter"><?php echo e($book->publisher ?: 'N/A'); ?></span>
                </div>
                <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-50 dark:border-dark-border/10">
                    <span class="font-bold text-slate-400 dark:text-gray-500 uppercase tracking-tighter">Ketebalan</span>
                    <span class="font-black text-slate-800 dark:text-white"><?php echo e($book->pages ?: '0'); ?> <span class="text-[9px] opacity-50">HAL</span></span>
                </div>
                <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-50 dark:border-dark-border/10">
                    <span class="font-bold text-slate-400 dark:text-gray-500 uppercase tracking-tighter">Ketersediaan</span>
                    <span class="font-black <?php echo e($book->stock > 0 ? 'text-emerald-500' : 'text-red-500'); ?> uppercase"><?php echo e($book->stock > 0 ? $book->stock . ' Unit' : 'Kosong'); ?></span>
                </div>
                <div class="text-center pt-2">
                    <p class="text-[9px] font-black text-slate-300 dark:text-gray-700 uppercase tracking-[0.2em] font-mono"><?php echo e($book->isbn ?: 'No-ISBN-Recorded'); ?></p>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-2 space-y-6">

            
            <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm dark:shadow-dark-soft border border-slate-100 dark:border-dark-border/20 p-8">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="inline-block px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest ring-1 ring-inset" 
                          style="background:<?php echo e($book->category->color); ?>15; color:<?php echo e($book->category->color); ?>; ring-color:<?php echo e($book->category->color); ?>30">
                        <?php echo e($book->category->name); ?>

                    </span>
                    <div class="flex items-center gap-1.5 ml-auto">
                        <div class="flex gap-0.5">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star text-[10px] <?php echo e($i <= round($book->rating) ? 'text-amber-400' : 'text-slate-200 dark:text-gray-800'); ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="text-xs font-black text-slate-800 dark:text-white"><?php echo e(number_format($book->rating,1)); ?></span>
                    </div>
                </div>

                <h1 class="text-3xl font-black text-slate-800 dark:text-white tracking-tight leading-tight mb-2"><?php echo e($book->title); ?></h1>
                <p class="text-slate-500 dark:text-gray-400 font-bold italic text-lg opacity-80 mb-6"><?php echo e($book->author); ?></p>

                <div class="flex items-center gap-6 py-4 border-y border-slate-50 dark:border-dark-border/10 text-xs font-black uppercase tracking-widest text-slate-400 dark:text-gray-600">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-eye text-primary-500/50"></i>
                        <span><?php echo e($book->views); ?> <span class="hidden sm:inline">Pembaca</span></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-comment-alt text-emerald-500/50"></i>
                        <span><?php echo e($book->rating_count); ?> <span class="hidden sm:inline">Ulasan</span></span>
                    </div>
                    <?php if($book->pdf_file): ?>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-file-pdf text-red-500/50"></i>
                        <span>Digital</span>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if($book->shelf_location): ?>
                <div class="mt-8 p-6 rounded-2xl bg-slate-900 border border-slate-800 shadow-2xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary-500/10 rounded-full -mr-16 -mt-16 blur-3xl transition-all group-hover:bg-primary-500/20"></div>
                    <div class="relative flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2">Informasi Penempatan Koleksi</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-[#00b4ff] flex items-center justify-center shadow-lg shadow-[#00b4ff]/20">
                                    <i class="fas fa-map-marker-alt text-white text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="text-white text-xl font-black tracking-tight"><?php echo e($book->shelf_location); ?></h4>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest italic leading-tight mt-1">Silakan cari di rak berkode tersebut</p>
                                </div>
                            </div>
                        </div>
                        <div class="hidden sm:block text-right">
                            <span class="text-[8px] font-black text-slate-700 uppercase tracking-widest border border-slate-800 px-3 py-1.5 rounded-lg mb-2 inline-block">Lokasi Terverifikasi</span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($book->description): ?>
                <div class="mt-8">
                    <p class="text-[10px] font-black text-slate-400 dark:text-gray-600 uppercase tracking-widest mb-4">Sinopsis & Ringkasan</p>
                    <p class="text-sm text-slate-600 dark:text-gray-300 leading-loose text-justify italic">"<?php echo e($book->description); ?>"</p>
                </div>
                <?php endif; ?>
            </div>

            
            <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm dark:shadow-dark-soft border border-slate-100 dark:border-dark-border/20 overflow-hidden">
                <div class="px-7 py-5 border-b border-slate-100 dark:border-dark-border/10 bg-slate-50/50 dark:bg-dark/30 flex items-center justify-between">
                    <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-widest">Opini & Ulasan Pembaca</h3>
                </div>

                <div class="p-8">
                    
                    <?php if(!$userReview && auth()->user()->loans()->where('book_id',$book->id)->exists()): ?>
                    <div class="bg-slate-50 dark:bg-dark/50 rounded-2xl p-6 mb-8 border border-slate-200 dark:border-dark-border/10 shadow-inner">
                        <p class="text-[10px] font-black text-slate-500 dark:text-gray-400 mb-4 uppercase tracking-widest">Tulis Pengalaman Membaca Anda</p>
                        <form action="<?php echo e(route('user.books.review', $book)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="flex gap-2 mb-4" id="star-rating">
                                <?php for($i=1;$i<=5;$i++): ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating" value="<?php echo e($i); ?>" class="hidden" required>
                                    <i class="fas fa-star text-2xl text-slate-200 dark:text-gray-800 hover:text-amber-400 transition-all star-icon" data-val="<?php echo e($i); ?>"></i>
                                </label>
                                <?php endfor; ?>
                            </div>
                            <textarea name="comment" rows="3" placeholder="Apa bagian favorit Anda dari buku ini?"
                                class="w-full px-5 py-4 bg-white dark:bg-dark border border-slate-200 dark:border-dark-border/10 rounded-2xl text-sm text-slate-800 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all resize-none shadow-sm"></textarea>
                            <button type="submit" class="mt-4 px-8 py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-xl text-xs font-black uppercase tracking-widest transition shadow-lg shadow-primary-900/10 active:scale-95">
                                Publikasikan Ulasan
                            </button>
                        </form>
                    </div>
                    <?php elseif($userReview): ?>
                    <div class="bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-100 dark:border-emerald-900/30 rounded-2xl p-4 mb-8 text-[10px] font-black uppercase tracking-widest text-emerald-700 dark:text-emerald-400 flex items-center gap-3">
                        <i class="fas fa-check-double text-lg"></i> Anda telah berpartisipasi memberikan opini untuk buku ini.
                    </div>
                    <?php endif; ?>

                    
                    <?php if($book->reviews->count()): ?>
                    <div class="space-y-8">
                        <?php $__currentLoopData = $book->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="group relative">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-dark dark:to-dark-bg flex items-center justify-center text-slate-500 dark:text-white text-sm font-black ring-1 ring-slate-200 dark:ring-dark-border/20 flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <?php echo e(strtoupper(substr($review->user->name,0,1))); ?>

                                </div>
                                <div class="flex-1 min-w-0 pt-0.5">
                                    <div class="flex items-center justify-between gap-4 mb-1">
                                        <span class="font-black text-xs text-slate-800 dark:text-white uppercase tracking-tight"><?php echo e($review->user->name); ?></span>
                                        <span class="text-[9px] font-black text-slate-300 dark:text-gray-700 uppercase tracking-widest"><?php echo e($review->created_at->diffForHumans()); ?></span>
                                    </div>
                                    <div class="flex gap-0.5 mb-2">
                                        <?php for($i=1;$i<=5;$i++): ?>
                                        <i class="fas fa-star text-[8px] <?php echo e($i <= $review->rating ? 'text-amber-400' : 'text-slate-100 dark:text-gray-800'); ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <?php if($review->comment): ?>
                                    <p class="text-sm text-slate-600 dark:text-gray-400 leading-relaxed italic text-justify">"<?php echo e($review->comment); ?>"</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php else: ?>
                    <div class="py-16 text-center">
                        <i class="fas fa-quote-left text-slate-100 dark:text-gray-800 text-5xl mb-4"></i>
                        <p class="text-xs font-black text-slate-400 dark:text-gray-600 uppercase tracking-widest">Belum ada opini publik</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <?php if($relatedBooks->count()): ?>
            <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm dark:shadow-dark-soft border border-slate-100 dark:border-dark-border/20 p-8">
                <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-widest mb-6">Mungkin Anda Suka Juga</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <?php $__currentLoopData = $relatedBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('user.books.show', $related)); ?>" class="group block">
                        <div class="aspect-[3/4] overflow-hidden rounded-xl mb-3 shadow-sm group-hover:shadow-xl transition-all group-hover:-translate-y-1">
                            <?php if($related->cover): ?>
                                <img src="<?php echo e(asset('storage/'.$related->cover)); ?>" alt="<?php echo e($related->title); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-slate-50 dark:bg-dark/50 border border-slate-100 dark:border-dark-border/10">
                                    <i class="fas fa-book text-slate-200 dark:text-gray-800 text-2xl"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <p class="text-[10px] font-black text-slate-800 dark:text-white uppercase tracking-tight line-clamp-2 leading-tight group-hover:text-primary-600 transition-colors"><?php echo e($related->title); ?></p>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Star rating interaction improvements
    const stars = document.querySelectorAll('.star-icon');
    stars.forEach((star, i) => {
        star.addEventListener('mouseenter', () => {
            stars.forEach((s, j) => s.classList.toggle('text-amber-400', j <= i));
            stars.forEach((s, j) => s.classList.toggle('text-slate-200', j > i));
            stars.forEach((s, j) => s.classList.toggle('dark:text-gray-800', j > i));
        });
        star.addEventListener('click', () => {
            const val = star.dataset.val;
            const input = document.querySelector(`input[name="rating"][value="${val}"]`);
            if(input) input.checked = true;
            stars.forEach((s, j) => {
                s.classList.toggle('text-amber-400', j < val);
                s.classList.toggle('text-slate-200', j >= val);
                s.classList.toggle('dark:text-gray-800', j >= val);
            });
        });
    });
    document.getElementById('star-rating')?.addEventListener('mouseleave', () => {
        const checked = document.querySelector('input[name="rating"]:checked');
        const val = checked ? checked.value : 0;
        stars.forEach((s, j) => {
            s.classList.toggle('text-amber-400', j < val);
            s.classList.toggle('text-slate-200', j >= val);
            s.classList.toggle('dark:text-gray-800', j >= val);
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\OneDrive\Desktop\perpustakaan-digital\resources\views/user/books/show.blade.php ENDPATH**/ ?>