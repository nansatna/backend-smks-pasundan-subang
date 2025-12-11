<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php if ($_SESSION['IdPengguna']==""): ?>
    <script src="../assets/js/login.js"></script>
<?php else: ?>
    <script src="../assets/js/dashboard.js"></script>
<?php endif; ?>

<!-- SweetAlert2 JS -->
<script src="../assets/js/all.js"></script>