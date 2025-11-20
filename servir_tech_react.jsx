import React, { useState, useEffect, useRef } from 'react';
import './estilos.css';

// ServirTechReact.jsx
// Conversión aproximada de la página PHP a un componente React single-file.
// Usa el CSS provisto (estilos.css) y reproduce la lógica de login.js con hooks.

export default function ServirTechApp() {
  // Estado global de usuario
  const [currentUser, setCurrentUser] = useState(null);

  // UI states
  const [welcomeHidden, setWelcomeHidden] = useState(false);
  const [authModalShow, setAuthModalShow] = useState(false);
  const [authTab, setAuthTab] = useState('login'); // 'login' | 'register'
  const [userMenuOpen, setUserMenuOpen] = useState(false);
  const [activePage, setActivePage] = useState('home');

  // Refs para cerrar al hacer click fuera
  const userSectionRef = useRef(null);

  // Form estados (controlados)
  const [loginEmail, setLoginEmail] = useState('');
  const [loginPassword, setLoginPassword] = useState('');
  const [loginUserType, setLoginUserType] = useState('client');

  const [regName, setRegName] = useState('');
  const [regEmail, setRegEmail] = useState('');
  const [regPassword, setRegPassword] = useState('');
  const [regUserType, setRegUserType] = useState('client');

  // Profile form values (edición local)
  const [profileName, setProfileName] = useState('');
  const [profileEmail, setProfileEmail] = useState('');
  const [profileType, setProfileType] = useState('Invitado');

  // Efecto para sincronizar profile fields cuando currentUser cambia
  useEffect(() => {
    if (currentUser) {
      setProfileName(currentUser.name || '');
      setProfileEmail(currentUser.email || '');
      setProfileType(
        currentUser.type === 'admin'
          ? 'Administrador'
          : currentUser.type === 'technician'
          ? 'Técnico'
          : currentUser.type === 'client'
          ? 'Cliente'
          : 'Invitado'
      );
    }
  }, [currentUser]);

  // Listener global para click fuera del user menu
  useEffect(() => {
    function handleClickOutside(e) {
      if (
        userSectionRef.current &&
        !userSectionRef.current.contains(e.target) &&
        userMenuOpen
      ) {
        setUserMenuOpen(false);
      }
    }
    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleKeyDown);
    return () => {
      document.removeEventListener('click', handleClickOutside);
      document.removeEventListener('keydown', handleKeyDown);
    };
  }, [userMenuOpen]);

  function handleKeyDown(e) {
    if (e.key === 'Escape') {
      setAuthModalShow(false);
      setUserMenuOpen(false);
    }
  }

  // Autenticación (simulada, no hay backend)
  function authenticateUser(email, password, userType, name = null) {
    const userName =
      name ||
      (userType === 'admin'
        ? 'Administrador'
        : userType === 'technician'
        ? 'Técnico'
        : 'Cliente');

    const user = {
      email,
      type: userType,
      name: userName,
    };

    setCurrentUser(user);
    setWelcomeHidden(true);
    setAuthModalShow(false);
    setActivePage('home');
    alert(`¡Bienvenido ${user.name}!`);
  }

  function skipWelcome() {
    const guest = { name: 'Invitado', type: 'guest', email: 'invitado@servistech.com' };
    setCurrentUser(guest);
    setWelcomeHidden(true);
    setActivePage('home');
  }

  function logout() {
    setCurrentUser(null);
    setWelcomeHidden(false);
    setUserMenuOpen(false);
    setActivePage('home');
  }

  function openAuthModal(tab = 'login') {
    setAuthTab(tab);
    setAuthModalShow(true);
  }

  function submitLogin(e) {
    e.preventDefault();
    if (loginEmail && loginPassword) {
      authenticateUser(loginEmail, loginPassword, loginUserType);
      setLoginEmail('');
      setLoginPassword('');
      setLoginUserType('client');
    }
  }

  function submitRegister(e) {
    e.preventDefault();
    if (regName && regEmail && regPassword) {
      authenticateUser(regEmail, regPassword, regUserType, regName);
      setRegName('');
      setRegEmail('');
      setRegPassword('');
      setRegUserType('client');
    }
  }

  function submitContact(e) {
    e.preventDefault();
    alert('¡Gracias por contactarnos! Nos comunicaremos contigo pronto.');
    // reset fields if you add them
  }

  function showPage(pageId) {
    setActivePage(pageId);
    setUserMenuOpen(false);
  }

  // Render helpers
  function UserAvatar({ name }) {
    return <div id="userAvatar" className="user-avatar">{name ? name.charAt(0).toUpperCase() : 'G'}</div>;
  }

  return (
    <div className="app-root">
      {/* Welcome screen */}
      <div id="welcomeScreen" className={`welcome-screen ${welcomeHidden ? 'hidden' : ''}`}>
        <div className="welcome-content">
          <div className="welcome-logo">S</div>
          <h1 className="welcome-title">ServirTech</h1>
          <p className="welcome-subtitle">Soluciones técnicas y soporte — Bienvenido.</p>

          <div className="welcome-buttons">
            <button className="welcome-btn" onClick={() => openAuthModal('login')}>Iniciar sesión</button>
            <button className="welcome-btn" onClick={() => openAuthModal('register')}>Registrarse</button>
            <button className="welcome-btn primary" onClick={skipWelcome}>Entrar como invitado</button>
          </div>
        </div>
      </div>

      {/* Auth modal */}
      <div id="authModal" className={`auth-modal ${authModalShow ? 'show' : ''}`} onClick={(e) => { if (e.target.id === 'authModal') setAuthModalShow(false); }}>
        <div className="auth-content">
          <button className="close-btn" onClick={() => setAuthModalShow(false)}>×</button>

          <div className="auth-tabs">
            <button className={`auth-tab ${authTab === 'login' ? 'active' : ''}`} onClick={() => setAuthTab('login')}>Iniciar</button>
            <button className={`auth-tab ${authTab === 'register' ? 'active' : ''}`} onClick={() => setAuthTab('register')}>Registro</button>
          </div>

          <form id="loginForm" className={`auth-form ${authTab === 'login' ? 'active' : ''}`} onSubmit={submitLogin}>
            <div className="form-group">
              <label>Correo</label>
              <input value={loginEmail} onChange={(e) => setLoginEmail(e.target.value)} id="loginEmail" type="email" required />
            </div>
            <div className="form-group">
              <label>Contraseña</label>
              <input value={loginPassword} onChange={(e) => setLoginPassword(e.target.value)} id="loginPassword" type="password" required />
            </div>
            <div className="form-group">
              <label>Tipo de usuario</label>
              <select value={loginUserType} onChange={(e) => setLoginUserType(e.target.value)} id="userType">
                <option value="client">Cliente</option>
                <option value="technician">Técnico</option>
                <option value="admin">Administrador</option>
              </select>
            </div>
            <button className="btn" type="submit">Ingresar</button>
          </form>

          <form id="registerForm" className={`auth-form ${authTab === 'register' ? 'active' : ''}`} onSubmit={submitRegister}>
            <div className="form-group">
              <label>Nombre</label>
              <input value={regName} onChange={(e) => setRegName(e.target.value)} id="regName" type="text" required />
            </div>
            <div className="form-group">
              <label>Correo</label>
              <input value={regEmail} onChange={(e) => setRegEmail(e.target.value)} id="regEmail" type="email" required />
            </div>
            <div className="form-group">
              <label>Contraseña</label>
              <input value={regPassword} onChange={(e) => setRegPassword(e.target.value)} id="regPassword" type="password" required />
            </div>
            <div className="form-group">
              <label>Tipo de usuario</label>
              <select value={regUserType} onChange={(e) => setRegUserType(e.target.value)} id="regUserType">
                <option value="client">Cliente</option>
                <option value="technician">Técnico</option>
                <option value="admin">Administrador</option>
              </select>
            </div>
            <button className="btn" type="submit">Crear cuenta</button>
          </form>
        </div>
      </div>

      {/* Main content container */}
      <div id="mainContent" className={`main-content ${welcomeHidden ? 'show' : ''}`}>
        <div className="container">
          <header>
            <div className="header-content">
              <div className="logo">ServirTech</div>

              <nav>
                <ul>
                  <li><a className={activePage === 'home' ? 'active' : ''} onClick={() => showPage('home')}>Inicio</a></li>
                  <li><a className={activePage === 'services' ? 'active' : ''} onClick={() => showPage('services')}>Servicios</a></li>
                  <li><a className={activePage === 'profile' ? 'active' : ''} onClick={() => showPage('profile')}>Perfil</a></li>
                  <li><a className={activePage === 'settings' ? 'active' : ''} onClick={() => showPage('settings')}>Configuración</a></li>
                  <li><a className={activePage === 'contact' ? 'active' : ''} onClick={() => showPage('contact')}>Contacto</a></li>
                </ul>
              </nav>

              <div className="user-section" ref={userSectionRef}>
                <div className="user-info">
                  <div id="userName" style={{ color: 'white', marginRight: '0.5rem' }}>{currentUser ? currentUser.name : ''}</div>
                  <div id="userRole" style={{ color: 'white', marginRight: '0.5rem' }}>{currentUser ? (currentUser.type === 'admin' ? 'Administrador' : currentUser.type === 'technician' ? 'Técnico' : currentUser.type === 'client' ? 'Cliente' : 'Invitado') : ''}</div>
                  <UserAvatar name={currentUser ? currentUser.name : null} />
                </div>

                <button id="hamburgerBtn" className={`hamburger-btn ${userMenuOpen ? 'active' : ''}`} onClick={() => setUserMenuOpen(!userMenuOpen)} aria-label="Abrir menú">
                  <span className="hamburger-line"></span>
                  <span className="hamburger-line"></span>
                  <span className="hamburger-line"></span>
                </button>

                <div id="userMenu" className={`user-menu ${userMenuOpen ? 'show' : ''}`}>
                  <div className="user-menu-item" onClick={() => { showPage('profile'); }}>
                    <span className="user-menu-icon">👤</span>Ver Perfil
                  </div>
                  <div className="user-menu-item" onClick={() => { showPage('settings'); }}>
                    <span className="user-menu-icon">⚙️</span>Configuración
                  </div>
                  <div className="user-menu-item" onClick={() => { openAuthModal('login'); }}>
                    <span className="user-menu-icon">🔐</span>Iniciar sesión
                  </div>
                  <div className="user-menu-item logout" onClick={logout}>
                    <span className="user-menu-icon">🚪</span>Cerrar sesión
                  </div>
                </div>
              </div>
            </div>
          </header>

          <main>
            {/* Pages */}
            <section id="home" className={`page ${activePage === 'home' ? 'active' : ''}`}>
              <div className="hero">
                <h1>Bienvenido a ServirTech</h1>
                <p>Ofrecemos soporte técnico, mantenimiento y soluciones a la medida.</p>
              </div>

              <div className="services-grid">
                <div className="service-card">
                  <div className="service-icon">🛠️</div>
                  <h3>Reparación</h3>
                  <p>Servicio técnico en sitio y remoto para equipos y redes.</p>
                </div>
                <div className="service-card">
                  <div className="service-icon">💻</div>
                  <h3>Soporte informático</h3>
                  <p>Mantenimiento preventivo y correctivo para tu infraestructura.</p>
                </div>
                <div className="service-card">
                  <div className="service-icon">🔒</div>
                  <h3>Seguridad</h3>
                  <p>Auditorías y soluciones para proteger tus activos digitales.</p>
                </div>
              </div>

              <div className="stats-container">
                <div className="stat-card">
                  <div className="stat-number">120+</div>
                  <div>Clientes satisfechos</div>
                </div>
                <div className="stat-card">
                  <div className="stat-number">500+</div>
                  <div>Servicios realizados</div>
                </div>
                <div className="stat-card">
                  <div className="stat-number">24/7</div>
                  <div>Soporte disponible</div>
                </div>
              </div>
            </section>

            <section id="services" className={`page ${activePage === 'services' ? 'active' : ''}`}>
              <h2>Servicios</h2>
              <p>Aquí iría la lista completa de servicios ofrecidos.</p>
            </section>

            <section id="profile" className={`page ${activePage === 'profile' ? 'active' : ''}`}>
              <div className="profile-container">
                <h2>Perfil</h2>
                <form onSubmit={(e) => { e.preventDefault(); alert('Perfil guardado (simulado)'); }}>
                  <div className="form-group">
                    <label>Nombre</label>
                    <input id="profileName" value={profileName} onChange={(e) => setProfileName(e.target.value)} />
                  </div>
                  <div className="form-group">
                    <label>Correo</label>
                    <input id="profileEmail" value={profileEmail} onChange={(e) => setProfileEmail(e.target.value)} />
                  </div>
                  <div className="form-group">
                    <label>Tipo</label>
                    <input id="profileType" value={profileType} readOnly />
                  </div>

                  <button className="btn" type="submit">Guardar</button>
                </form>
              </div>
            </section>

            <section id="settings" className={`page ${activePage === 'settings' ? 'active' : ''}`}>
              <div className="settings-container">
                <h2>Configuración</h2>
                <div className="settings-section">
                  <h3>Preferencias</h3>
                  <div className="setting-item">
                    <div>Notificaciones</div>
                    <div onClick={(e) => e.currentTarget.classList.toggle('active')} className="toggle-switch"></div>
                  </div>
                </div>
                <div className="settings-section">
                  <h3>Seguridad</h3>
                  <div className="setting-item">
                    <div>Cambiar contraseña</div>
                    <button className="btn" onClick={() => alert('Función de cambiar contraseña - En desarrollo')}>Cambiar</button>
                  </div>
                </div>
              </div>
            </section>

            <section id="contact" className={`page ${activePage === 'contact' ? 'active' : ''}`}>
              <h2>Contacto</h2>
              <form id="contactForm" onSubmit={submitContact}>
                <div className="form-group">
                  <label>Nombre</label>
                  <input required />
                </div>
                <div className="form-group">
                  <label>Correo</label>
                  <input type="email" required />
                </div>
                <div className="form-group">
                  <label>Mensaje</label>
                  <textarea required></textarea>
                </div>
                <button className="btn" type="submit">Enviar</button>
              </form>
            </section>
          </main>

          <footer style={{ padding: '2rem', textAlign: 'center' }}>
            © {new Date().getFullYear()} ServirTech
          </footer>
        </div>
      </div>
    </div>
  );
}
