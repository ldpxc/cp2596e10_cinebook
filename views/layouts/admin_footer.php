        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const flashAlert = document.getElementById('adminFlashAlert');
    const progressBar = document.getElementById('flashProgressBar');
    if (flashAlert) {
        if (progressBar) {

            setTimeout(function() {
                progressBar.style.width = '0%';
            }, 50);
        }
        setTimeout(function () {
            flashAlert.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            flashAlert.style.opacity = '0';
            flashAlert.style.transform = 'translateY(-15px)';
            setTimeout(function () {
                flashAlert.remove();
            }, 600);
        }, 4000);
    }
});
</script>
</body>
</html>
