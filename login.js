  let currentUser = null;

        // Funciones de autenticación
        function showAuthModal(type) {
            const modal = document.getElementById('authModal');
            modal.classList.add('show');
            switchAuthTab(type);
        }

        function closeAuthModal() {
            document.getElementById('authModal').classList.remove('show');
        }

        function switchAuthTab(type) {
            const loginTab = document.getElementById('loginTab');
            const registerTab = document.getElementById('registerTab');
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');

            if (type === 'login') {
                loginTab.classList.add('active');
                registerTab.classList.remove('active');
                loginForm.classList.add('active');
                registerForm.classList.remove('active');
            } else {
                registerTab.classList.add('active');
                loginTab.classList.remove('active');
                registerForm.classList.add('active');
                loginForm.classList.remove('active');
            }
        }

        function skipWelcome() {
            document.getElementById('welcomeScreen').classList.add('hidden');
            document.getElementById('mainContent').classList.add('show');
            
            currentUser = {
                name: 'Invitado',
                type: 'guest',
                email: 'invitado@servistech.com'
            };
            updateUserInfo();
        }

        function authenticateUser(email, password, userType, name = null) {
            currentUser = {
                email: email,
                type: userType,
                name: name || (userType === 'admin' ? 'Administrador' : 
                              userType === 'technician' ? 'Técnico' : 'Cliente')
            };

            document.getElementById('welcomeScreen').classList.add('hidden');
            document.getElementById('authModal').classList.remove('show');
            document.getElementById('mainContent').classList.add('show');
            
            updateUserInfo();
            
            alert(`¡Bienvenido ${currentUser.name}!`);
        }

        function updateUserInfo() {
            document.getElementById('userName').textContent = currentUser.name;
            document.getElementById('userRole').textContent = 
                currentUser.type === 'admin' ? 'Administrador' :
                currentUser.type === 'technician' ? 'Técnico' :
                currentUser.type === 'client' ? 'Cliente' : 'Invitado';
            document.getElementById('userAvatar').textContent = currentUser.name.charAt(0).toUpperCase();
            
            // Actualizar perfil si existe
            const profileName = document.getElementById('profileName');
            const profileEmail = document.getElementById('profileEmail');
            const profileType = document.getElementById('profileType');
            
            if (profileName) profileName.value = currentUser.name;
            if (profileEmail) profileEmail.value = currentUser.email;
            if (profileType) profileType.value = currentUser.type === 'admin' ? 'Administrador' :
                                                    currentUser.type === 'technician' ? 'Técnico' :
                                                    currentUser.type === 'client' ? 'Cliente' : 'Invitado';
        }

        function logout() {
            currentUser = null;
            document.getElementById('mainContent').classList.remove('show');
            document.getElementById('welcomeScreen').classList.remove('hidden');
            closeUserMenu(); // Cerrar el menú al hacer logout
        }

        // Funciones del menú hamburguesa
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            const btn = document.getElementById('hamburgerBtn');
            
            if (menu.classList.contains('show')) {
                closeUserMenu();
            } else {
                openUserMenu();
            }
        }

        function openUserMenu() {
            const menu = document.getElementById('userMenu');
            const btn = document.getElementById('hamburgerBtn');
            
            menu.classList.add('show');
            btn.classList.add('active');
        }

        function closeUserMenu() {
            const menu = document.getElementById('userMenu');
            const btn = document.getElementById('hamburgerBtn');
            
            menu.classList.remove('show');
            btn.classList.remove('active');
        }

        // Cerrar menú al hacer clic fuera
        document.addEventListener('click', function(e) {
            const userSection = document.querySelector('.user-section');
            const menu = document.getElementById('userMenu');
            
            if (!userSection.contains(e.target) && menu.classList.contains('show')) {
                closeUserMenu();
            }
        });

        function showPage(pageId) {
            const pages = document.querySelectorAll('.page');
            pages.forEach(page => page.classList.remove('active'));
            
            document.getElementById(pageId).classList.add('active');
            
            const navLinks = document.querySelectorAll('nav a');
            navLinks.forEach(link => link.classList.remove('active'));
            
            // Encontrar el link correspondiente y marcarlo como activo
            const activeLink = document.querySelector(`nav a[onclick="showPage('${pageId}')"]`);
            if (activeLink) {
                activeLink.classList.add('active');
            }
            
            // Cerrar el menú de usuario después de navegar
            closeUserMenu();
            
            // Actualizar información del perfil si se está viendo esa página
            if (pageId === 'profile' && currentUser) {
                updateUserInfo();
            }
        }

        // Funciones de perfil y configuración
        function editProfile() {
            alert('Función de editar perfil - En desarrollo');
        }

        function toggleSetting(element) {
            element.classList.toggle('active');
        }

        function changePassword() {
            alert('Función de cambiar contraseña - En desarrollo');
        }

        // Event listeners
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            const userType = document.getElementById('userType').value;
            
            if (email && password) {
                authenticateUser(email, password, userType);
                this.reset();
            }
        });

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('regName').value;
            const email = document.getElementById('regEmail').value;
            const password = document.getElementById('regPassword').value;
            const userType = document.getElementById('regUserType').value;
            
            if (name && email && password) {
                authenticateUser(email, password, userType, name);
                this.reset();
            }
        });

        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('¡Gracias por contactarnos! Nos comunicaremos contigo pronto.');
            this.reset();
        });

        // Cerrar modal al hacer clic fuera
        document.getElementById('authModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAuthModal();
            }
        });

        // Cerrar modal con tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAuthModal();
                closeUserMenu();
            }
        });