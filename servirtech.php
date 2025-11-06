<?php
session_start();
require_once 'config.php';
require_once 'includes.php';

// Verificar si hay una acción específica
$action = $_GET['action'] ?? 'home';
$page = $_GET['page'] ?? 'home';

// Procesar acciones de autenticación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'login':
                $result = loginUser($_POST['email'], $_POST['password'], $_POST['userType']);
                if ($result['success']) {
                    $_SESSION['user'] = $result['user'];
                    header('Location: servistech.php');
                    exit;
                } else {
                    $error = $result['message'];
                }
                break;
                
            case 'register':
                $result = registerUser($_POST['name'], $_POST['email'], $_POST['phone'], $_POST['password'], $_POST['userType']);
                if ($result['success']) {
                    $_SESSION['user'] = $result['user'];
                    header('Location: servistech.php');
                    exit;
                } else {
                    $error = $result['message'];
                }
                break;
                
            case 'contact':
                $result = processContactForm($_POST);
                if ($result['success']) {
                    $success = $result['message'];
                } else {
                    $error = $result['message'];
                }
                break;
        }
    }
}

// Procesar logout
if ($action === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Procesar modo invitado
if ($action === 'guest') {
    $_SESSION['user'] = [
        'id' => 0,
        'name' => 'Invitado',
        'email' => 'invitado@servistech.com',
        'type' => 'guest'
    ];
    header('Location: index.php');
    exit;
}

$isLoggedIn = isset($_SESSION['user']);
$currentUser = $_SESSION['user'] ?? null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/estilos.css">
    <title>ServisTech - Mantenimiento de Electrodomésticos</title>
</head>
<body>

<?php if (!$isLoggedIn): ?>
    <!-- Pantalla de Bienvenida -->
    <div class="welcome-screen" id="welcomeScreen">
        <div class="welcome-content">
            <div class="welcome-logo">⚡</div>
            <h1 class="welcome-title">¡Bienvenido a ServisTech!</h1>
            <p class="welcome-subtitle">Tu servicio técnico de confianza para electrodomésticos y electrónicos</p>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="welcome-buttons">
                <button class="welcome-btn primary" onclick="showAuthModal('login')">
                    👤 Iniciar Sesión
                </button>
                <button class="welcome-btn" onclick="showAuthModal('register')">
                    📝 Registrarse
                </button>
                <a href="?action=guest" class="welcome-btn guest">
                    🚶 Entrar como Invitado
                </a>
            </div>
            
            <p style="margin-top: 1rem; font-size: 0.9rem; opacity: 0.9; text-align: center;">
                <em>Como invitado tendrás acceso completo a la plataforma</em>
            </p>
            
            <!-- Usuarios de prueba -->
            <div style="margin-top: 2rem; padding: 1rem; background: rgba(0,0,0,0.3); border-radius: 8px; font-size: 0.8rem;">
                <h4>Usuarios de prueba:</h4>
                <p><strong>Admin:</strong> admin@servistech.com / admin123</p>
                <p><strong>Técnico:</strong> tecnico@servistech.com / tecnico123</p>
                <p><strong>Cliente:</strong> cliente@servistech.com / cliente123</p>
            </div>
        </div>
    </div>

    <!-- Modal de Login/Registro -->
    <div class="auth-modal" id="authModal">
        <div class="auth-content">
            <button class="close-btn" onclick="closeAuthModal()">&times;</button>
            
            <div class="auth-tabs">
                <button class="auth-tab active" id="loginTab" onclick="switchAuthTab('login')">Iniciar Sesión</button>
                <button class="auth-tab" id="registerTab" onclick="switchAuthTab('register')">Registrarse</button>
            </div>

            <!-- Formulario de Login -->
            <form class="auth-form active" id="loginForm" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label for="loginEmail">Email</label>
                    <input type="email" name="email" id="loginEmail" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Contraseña</label>
                    <input type="password" name="password" id="loginPassword" required>
                </div>
                <div class="form-group">
                    <label for="userType">Tipo de Usuario</label>
                    <select name="userType" id="userType" required>
                        <option value="client">Cliente</option>
                        <option value="technician">Técnico</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>
                <button type="submit" class="btn">Iniciar Sesión</button>
            </form>

            <!-- Formulario de Registro -->
            <form class="auth-form" id="registerForm" method="POST">
                <input type="hidden" name="action" value="register">
                <div class="form-group">
                    <label for="regName">Nombre Completo</label>
                    <input type="text" name="name" id="regName" required>
                </div>
                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <input type="email" name="email" id="regEmail" required>
                </div>
                <div class="form-group">
                    <label for="regPhone">Teléfono</label>
                    <input type="tel" name="phone" id="regPhone" required>
                </div>
                <div class="form-group">
                    <label for="regPassword">Contraseña</label>
                    <input type="password" name="password" id="regPassword" required>
                </div>
                <div class="form-group">
                    <label for="regUserType">Tipo de Usuario</label>
                    <select name="userType" id="regUserType" required>
                        <option value="client">Cliente</option>
                        <option value="technician">Técnico</option>
                    </select>
                </div>
                <button type="submit" class="btn">Registrarse</button>
            </form>
        </div>
    </div>

<?php else: ?>
    <!-- Contenido principal -->
    <div class="main-content" id="mainContent">
        <div class="container">
            <header>
                <div class="header-content">
                    <div class="logo">⚡ ServisTech</div>
                    
                    <nav>
                        <ul>
                            <li><a href="?page=home" class="<?php echo $page === 'home' ? 'active' : ''; ?>">Inicio</a></li>
                            <li><a href="?page=services" class="<?php echo $page === 'services' ? 'active' : ''; ?>">Servicios</a></li>
                            <li><a href="?page=contact" class="<?php echo $page === 'contact' ? 'active' : ''; ?>">Contacto</a></li>
                        </ul>
                    </nav>

                    <div class="user-section">
                        <div class="user-info">
                            <div class="user-avatar"><?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?></div>
                            <div>
                                <div><?php echo htmlspecialchars($currentUser['name']); ?></div>
                                <div style="font-size: 0.8rem; opacity: 0.8;">
                                    <?php 
                                    echo $currentUser['type'] === 'admin' ? 'Administrador' :
                                         ($currentUser['type'] === 'technician' ? 'Técnico' :
                                         ($currentUser['type'] === 'client' ? 'Cliente' : 'Invitado'));
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                        <button class="hamburger-btn" id="hamburgerBtn" onclick="toggleUserMenu()">
                            <div class="hamburger-line"></div>
                            <div class="hamburger-line"></div>
                            <div class="hamburger-line"></div>
                        </button>

                        <div class="user-menu" id="userMenu">
                            <a href="?page=profile" class="user-menu-item">
                                <span class="user-menu-icon">👤</span>
                                Ver Perfil
                            </a>
                            <a href="?page=settings" class="user-menu-item">
                                <span class="user-menu-icon">⚙️</span>
                                Ajustes
                            </a>
                            <?php if ($currentUser['type'] === 'guest'): ?>
                                <div style="border-top: 1px solid #eee; margin: 0.5rem 0; padding-top: 0.5rem;">
                                    <a href="#" onclick="showAuthModal('login')" class="user-menu-item">
                                        <span class="user-menu-icon">👤</span>
                                        Crear Cuenta
                                    </a>
                                </div>
                            <?php endif; ?>
                            <a href="?action=logout" class="user-menu-item logout">
                                <span class="user-menu-icon">🚪</span>
                                <?php echo $currentUser['type'] === 'guest' ? 'Salir' : 'Cerrar Sesión'; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main>
                <?php
                // Mostrar mensajes de éxito o error
                if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif;
                
                if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif;

                // Contenido según la página
                switch ($page) {
                    case 'services':
                        ?>
                        <h2>Servicios Técnicos</h2>
                        <div class="services-grid">
                            <div class="service-card">
                                <h3>🔧 Reparación de Electrodomésticos</h3>
                                <p>Reparamos neveras, lavadoras, microondas y más.</p>
                            </div>
                            <div class="service-card">
                                <h3>⚡ Instalación Eléctrica</h3>
                                <p>Instalación y mantenimiento de sistemas eléctricos.</p>
                            </div>
                            <div class="service-card">
                                <h3>🛠️ Mantenimiento Preventivo</h3>
                                <p>Mantenimiento regular para evitar averías.</p>
                            </div>
                        </div>
                        <?php
                        break;
                        
                    case 'contact':
                        ?>
                        <h2>Contacto</h2>
                        <div class="contact-container">
                            <div class="contact-info">
                                <h3>Información de Contacto</h3>
                                <p><strong>📞 Teléfono:</strong> +57 300 123 4567</p>
                                <p><strong>📧 Email:</strong> info@servistech.com</p>
                                <p><strong>📍 Dirección:</strong> Bogotá, Colombia</p>
                                <p><strong>🕒 Horario:</strong> Lun-Vie 8:00-18:00, Sáb 8:00-14:00</p>
                            </div>
                            <form method="POST" class="contact-form">
                                <input type="hidden" name="action" value="contact">
                                <div class="form-group">
                                    <label>Nombre:</label>
                                    <input type="text" name="name" required>
                                </div>
                                <div class="form-group">
                                    <label>Email:</label>
                                    <input type="email" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label>Teléfono:</label>
                                    <input type="tel" name="phone">
                                </div>
                                <div class="form-group">
                                    <label>Mensaje:</label>
                                    <textarea name="message" required></textarea>
                                </div>
                                <button type="submit" class="btn">Enviar Mensaje</button>
                            </form>
                        </div>
                        <?php
                        break;
                        
                    case 'profile':
                        ?>
                        <h2>Perfil de Usuario</h2>
                        <div class="profile-container">
                            <div class="profile-info">
                                <div class="profile-avatar">
                                    <?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?>
                                </div>
                                <h3><?php echo htmlspecialchars($currentUser['name']); ?></h3>
                                <p><?php echo htmlspecialchars($currentUser['email']); ?></p>
                                <span class="profile-type">
                                    <?php 
                                    echo $currentUser['type'] === 'admin' ? 'Administrador' :
                                         ($currentUser['type'] === 'technician' ? 'Técnico' :
                                         ($currentUser['type'] === 'client' ? 'Cliente' : 'Usuario Invitado'));
                                    ?>
                                </span>
                            </div>
                            <?php if ($currentUser['type'] === 'guest'): ?>
                                <div class="guest-notice">
                                    <p><strong>ℹ️ Perfil de Invitado</strong></p>
                                    <p>Estás navegando como invitado. Los cambios no se guardarán permanentemente.</p>
                                    <button onclick="showAuthModal('register')" class="btn">Crear Cuenta Permanente</button>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php
                        break;
                        
                    case 'settings':
                        ?>
                        <h2>Configuración</h2>
                        <div class="settings-container">
                            <div class="setting-item">
                                <h3>Notificaciones</h3>
                                <p>Recibir notificaciones por email</p>
                                <label class="toggle">
                                    <input type="checkbox" checked>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="setting-item">
                                <h3>Tema</h3>
                                <p>Cambiar apariencia de la aplicación</p>
                                <select class="setting-select">
                                    <option>Claro</option>
                                    <option>Oscuro</option>
                                    <option>Automático</option>
                                </select>
                            </div>
                            <?php if ($currentUser['type'] === 'guest'): ?>
                                <div class="guest-notice">
                                    <p><strong>ℹ️ Configuración Temporal</strong></p>
                                    <p>Como invitado, la configuración no se guardará permanentemente.</p>
                                    <button onclick="showAuthModal('register')" class="btn">Crear Cuenta para Guardar</button>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php
                        break;
                        
                    default:
                        ?>
                        <h2>Bienvenido a ServisTech</h2>
                        <div class="home-content">
                            <div class="welcome-card">
                                <h3>🏠 Tu plataforma de servicios técnicos de confianza</h3>
                                <p>En ServisTech nos especializamos en el mantenimiento y reparación de electrodomésticos y equipos electrónicos. Contamos con técnicos certificados y experiencia de más de 10 años en el sector.</p>
                                
                                <div class="stats-grid">
                                    <div class="stat-item">
                                        <div class="stat-number">500+</div>
                                        <div class="stat-label">Clientes Satisfechos</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-number">98%</div>
                                        <div class="stat-label">Tasa de Éxito</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-number">24/7</div>
                                        <div class="stat-label">Soporte</div>
                                    </div>
                                </div>
                                
                                <?php if ($currentUser['type'] === 'guest'): ?>
                                    <div class="guest-welcome">
                                        <p><strong>👋 ¡Hola, <?php echo htmlspecialchars($currentUser['name']); ?>!</strong></p>
                                        <p>Estás explorando nuestra plataforma como invitado. Tienes acceso completo a todas las funcionalidades.</p>
                                        <button onclick="showAuthModal('register')" class="btn">Crear Cuenta Permanente</button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                        break;
                }
                ?>
            </main>
        </div>
    </div>
<?php endif; ?>

<script>
// JavaScript para los modales y menús
function showAuthModal(type) {
    document.getElementById('authModal').style.display = 'flex';
    switchAuthTab(type);
}

function closeAuthModal() {
    document.getElementById('authModal').style.display = 'none';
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

function toggleUserMenu() {
    const menu = document.getElementById('userMenu');
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

// Cerrar modal si se hace clic fuera
window.onclick = function(event) {
    const modal = document.getElementById('authModal');
    if (event.target == modal) {
        closeAuthModal();
    }
}
</script>

<style>
/* CSS básico para que funcione */
body { margin: 0; font-family: Arial, sans-serif; }
.welcome-screen { 
    min-height: 100vh; 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex; 
    align-items: center; 
    justify-content: center; 
    color: white;
}
.welcome-content { text-align: center; max-width: 500px; padding: 2rem; }
.welcome-logo { font-size: 4rem; margin-bottom: 1rem; }
.welcome-title { font-size: 2.5rem; margin-bottom: 1rem; }
.welcome-subtitle { font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9; }
.welcome-btn { 
    padding: 12px 24px; 
    margin: 0 10px; 
    border: 2px solid white; 
    background: transparent; 
    color: white; 
    border-radius: 25px; 
    cursor: pointer; 
    font-size: 1rem;
    transition: all 0.3s;
}
.welcome-btn:hover { background: white; color: #667eea; }
.welcome-btn.primary { background: white; color: #667eea; }
.welcome-btn.primary:hover { background: transparent; color: white; }

.auth-modal { 
    display: none; 
    position: fixed; 
    z-index: 1000; 
    left: 0; 
    top: 0; 
    width: 100%; 
    height: 100%; 
    background-color: rgba(0,0,0,0.4); 
    align-items: center;
    justify-content: center;
}
.auth-content { 
    background: white; 
    padding: 2rem; 
    border-radius: 8px; 
    width: 90%; 
    max-width: 400px; 
    position: relative;
}
.close-btn { 
    position: absolute; 
    right: 15px; 
    top: 15px; 
    font-size: 24px; 
    cursor: pointer; 
    border: none; 
    background: none;
}
.auth-tabs { display: flex; margin-bottom: 2rem; }
.auth-tab { 
    flex: 1; 
    padding: 10px; 
    border: none; 
    background: #f0f0f0; 
    cursor: pointer; 
}
.auth-tab.active { background: #667eea; color: white; }
.auth-form { display: none; }
.auth-form.active { display: block; }
.form-group { margin-bottom: 1rem; }
.form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
.form-group input, .form-group select, .form-group textarea { 
    width: 100%; 
    padding: 10px; 
    border: 1px solid #ddd; 
    border-radius: 4px; 
    box-sizing: border-box;
}
.btn { 
    width: 100%; 
    padding: 12px; 
    background: #667eea; 
    color: white; 
    border: none; 
    border-radius: 4px; 
    cursor: pointer; 
    font-size: 1rem;
}
.btn:hover { background: #5a6fd8; }

.main-content { min-height: 100vh; background: #f5f5f5; }
.container { max-width: 1200px; margin: 0 auto; }
header { 
    background: white; 
    padding: 1rem 2rem; 
    box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
}
.header-content { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
}
.logo { font-size: 1.5rem; font-weight: bold; color: #667eea; }
nav ul { list-style: none; display: flex; margin: 0; padding: 0; }
nav li { margin: 0 1rem; }
nav a { text-decoration: none; color: #333; padding: 0.5rem 1rem; border-radius: 4px; }
nav a:hover, nav a.active { background: #667eea; color: white; }
.user-section { position: relative; display: flex; align-items: center; }
.user-info { display: flex; align-items: center; margin-right: 1rem; }
.user-avatar { 
    width: 40px; 
    height: 40px; 
    background: #667eea; 
    color: white; 
    border-radius: 50%; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    margin-right: 0.5rem;
}
.hamburger-btn { 
    background: none; 
    border: none; 
    cursor: pointer; 
    display: flex; 
    flex-direction: column; 
    width: 24px; 
    height: 18px; 
    justify-content: space-between;
}
.hamburger-line { 
    width: 100%; 
    height: 2px; 
    background: #333; 
    transition: all 0.3s;
}
.user-menu { 
    position: absolute; 
    top: 100%; 
    right: 0; 
    background: white; 
    border: 1px solid #ddd; 
    border-radius: 4px; 
    box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
    display: none;
    min-width: 150px;
}
.user-menu-item { 
    display: block; 
    padding: 0.75rem 1rem; 
    text-decoration: none; 
    color: #333; 
    border-bottom: 1px solid #eee;
}
.user-menu-item:hover { background: #f5f5f5; }
.user-menu-item.logout { color: #e74c3c; }
main { padding: 2rem; }
.alert { 
    padding: 1rem; 
    margin-bottom: 1rem; 
    border-radius: 4px; 
}
.alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
</style>

<script src="assets/js/main.js"></script>

</body>
</html>