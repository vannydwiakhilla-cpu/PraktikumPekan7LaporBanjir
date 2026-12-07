
<?php if($tinggi < 30): ?>
    <span class="badge badge-waspada">WASPADA</span>
    <p class="saran saran-waspada">Pantau perkembangan air dan amankan barang di lantai dasar.</p>
<?php elseif($tinggi <= 70): ?>
    <span class="badge badge-siaga">SIAGA</span>
    <p class="saran saran-siaga">Siapkan tas darurat dan pindahkan barang berharga ke tempat tinggi.</p>
<?php else: ?>
    <span class="badge badge-awas">AWAS</span>
    <p class="saran saran-awas">Segera evakuasi ke tempat aman dan hubungi petugas BPBD.</p>
<?php endif; ?>
<?php /**PATH D:\PABW\TugasPraktikumM7LaporBanjir\TugasPraktikumM7LaporBanjir\resources\views/partials/status-badge.blade.php ENDPATH**/ ?>