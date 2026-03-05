        </main>

        <footer>
            <p>&copy; 2024 Secure Email Authentication System. Built with PHP & MySQL.</p>
        </footer>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.getElementById('login-tab').style.display = 'none';
            document.getElementById('register-tab').style.display = 'none';

            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));

            // Show selected tab
            document.getElementById(tabName + '-tab').style.display = 'block';

            // Add active class to clicked button
            event.target.classList.add('active');
        }
    </script>
</body>
</html>