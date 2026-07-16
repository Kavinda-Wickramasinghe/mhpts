            </main>
        </div>
    </div>
    
    <!-- Footer -->
    <footer style="background-color: var(--secondary-color); color: white; padding: 20px; text-align: center; margin-top: 40px;">
        <small>&copy; 2026 Mental Health Support System. All rights reserved.</small>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirm delete actions
        function confirmDelete(name = '') {
            return confirm('Are you sure you want to delete' + (name ? ' ' + name : ' this item') + '?');
        }
        
        // Show toast notifications
        function showToast(message, type = 'info') {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            alertDiv.style.top = '20px';
            alertDiv.style.right = '20px';
            alertDiv.style.zIndex = '9999';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }
    </script>
</body>
</html>
