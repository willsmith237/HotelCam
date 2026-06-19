<?php
// views/superadmincontrolleurs/inscription-super-admin.php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Super Admin - HotelCam</title>
    
    <!-- Bootstrap -->
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #ff9800;
            --dark-bg: #0d0d0d;
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: var(--dark-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            background: #1a1a1a;
            border-radius: 16px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border: 1px solid #2d2d2d;
        }
        
        .register-container .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-container .logo .icon {
            background: var(--primary);
            color: black;
            font-weight: bold;
            font-size: 24px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }
        
        .register-container .logo h2 {
            color: white;
            font-weight: 600;
        }
        
        .register-container .logo h2 span {
            color: var(--primary);
        }
        
        .register-container .logo p {
            color: #aaa;
            font-size: 14px;
        }
        
        .form-control {
            background: #2d2d2d;
            border: 1px solid #3d3d3d;
            color: white;
            padding: 12px 15px;
            border-radius: 8px;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(255,152,0,0.25);
            background: #2d2d2d;
            color: white;
        }
        
        .form-control::placeholder {
            color: #888;
        }
        
        .form-label {
            color: #ccc;
            font-weight: 500;
            font-size: 14px;
        }
        
        .btn-register {
            background: var(--primary);
            color: black;
            font-weight: 600;
            padding: 14px;
            border: none;
            border-radius: 8px;
            width: 100%;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            background: #e68900;
            transform: translateY(-2px);
        }
        
        .btn-register:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .alert-custom {
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 15px;
        }
        
        .password-strength {
            height: 4px;
            border-radius: 4px;
            margin-top: 8px;
            transition: all 0.3s;
            background: #2d2d2d;
        }
        
        .password-strength.weak { background: #ef4444; width: 30%; }
        .password-strength.medium { background: #f59e0b; width: 60%; }
        .password-strength.strong { background: #10b981; width: 100%; }
        
        .login-link {
            text-align: center;
            color: #aaa;
            margin-top: 20px;
            font-size: 14px;
        }
        
        .login-link a {
            color: var(--primary);
            text-decoration: none;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .input-group-text {
            background: #2d2d2d;
            border: 1px solid #3d3d3d;
            color: #aaa;
        }
        
        .toggle-password {
            cursor: pointer;
            color: #aaa;
        }
        
        .toggle-password:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>

<div class="register-container">
    <!-- Logo -->
    <div class="logo">
        <div class="icon">HC</div>
        <h2>Hôtel<span>Cam</span></h2>
        <p>Inscription Super Administrateur</p>
    </div>

    <!-- Messages -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-custom">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-custom">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <!-- Formulaire -->
    <form action="../../controlleurs/superadmincontrolleurs/SuperAdminControllers.php?action=create" method="POST">
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-person me-1"></i> Nom <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom" class="form-control" 
                       placeholder="Votre nom" required 
                       value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-person me-1"></i> Prénom <span class="text-danger">*</span>
                </label>
                <input type="text" name="prenom" class="form-control" 
                       placeholder="Votre prénom" required
                       value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-envelope me-1"></i> Email <span class="text-danger">*</span>
            </label>
            <input type="email" name="email" class="form-control" 
                   placeholder="exemple@email.com" required
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-telephone me-1"></i> Téléphone <span class="text-danger">*</span>
            </label>
            <input type="tel" name="telephone" class="form-control" 
                   placeholder="6XXXXXXXX" required pattern="[0-9]{9,15}"
                   value="<?php echo isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : ''; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-lock me-1"></i> Mot de passe <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <input type="password" name="mot_passe" id="mot_passe" class="form-control" 
                       placeholder="Minimum 6 caractères" required minlength="6">
                <span class="input-group-text toggle-password" onclick="togglePassword('mot_passe')">
                    <i class="bi bi-eye" id="mot_passe_icon"></i>
                </span>
            </div>
            <div id="passwordStrength" class="password-strength"></div>
            <small class="text-secondary" id="passwordHelp">Minimum 6 caractères</small>
        </div>

        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-lock me-1"></i> Confirmer le mot de passe <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <input type="password" name="confirmer_mot_passe" id="confirmer_mot_passe" class="form-control" 
                       placeholder="Retapez votre mot de passe" required>
                <span class="input-group-text toggle-password" onclick="togglePassword('confirmer_mot_passe')">
                    <i class="bi bi-eye" id="confirmer_mot_passe_icon"></i>
                </span>
            </div>
            <div id="passwordMatch" class="small mt-1"></div>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="terms" required>
            <label class="form-check-label text-secondary" for="terms">
                J'accepte les <a href="#" class="text-warning">conditions d'utilisation</a>
            </label>
        </div>

        <button type="submit" class="btn-register" id="btnRegister">
            <i class="bi bi-person-plus me-2"></i> Créer mon compte
        </button>
    </form>

    <div class="login-link">
        Déjà un compte ? <a href="../inscription/connexion.php">Se connecter</a>
    </div>
</div>

<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>

<script>
    // Toggle password visibility
    function togglePassword(fieldId) {
        const input = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + '_icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    // Password strength
    const motPasse = document.getElementById('mot_passe');
    const strengthBar = document.getElementById('passwordStrength');
    const passwordHelp = document.getElementById('passwordHelp');

    motPasse.addEventListener('input', function() {
        const value = this.value;
        let strength = 0;
        
        if (value.length >= 6) strength++;
        if (value.length >= 10) strength++;
        if (/[a-z]/.test(value) && /[A-Z]/.test(value)) strength++;
        if (/\d/.test(value)) strength++;
        if (/[^a-zA-Z0-9]/.test(value)) strength++;

        strengthBar.className = 'password-strength';
        
        if (value.length === 0) {
            strengthBar.style.width = '0';
            passwordHelp.textContent = 'Minimum 6 caractères';
            passwordHelp.className = 'text-secondary';
        } else if (strength <= 2) {
            strengthBar.classList.add('weak');
            passwordHelp.textContent = 'Faible - Ajoutez des caractères spéciaux et chiffres';
            passwordHelp.className = 'text-danger';
        } else if (strength <= 3) {
            strengthBar.classList.add('medium');
            passwordHelp.textContent = 'Moyen - Bon début';
            passwordHelp.className = 'text-warning';
        } else if (strength <= 4) {
            strengthBar.classList.add('strong');
            passwordHelp.textContent = 'Fort - Excellent mot de passe';
            passwordHelp.className = 'text-success';
        } else {
            strengthBar.classList.add('strong');
            passwordHelp.textContent = 'Très fort - Parfait !';
            passwordHelp.className = 'text-success';
        }
    });

    // Password match
    const confirmerMotPasse = document.getElementById('confirmer_mot_passe');
    const passwordMatch = document.getElementById('passwordMatch');

    function checkPasswordMatch() {
        const p1 = motPasse.value;
        const p2 = confirmerMotPasse.value;
        
        if (p2.length === 0) {
            passwordMatch.innerHTML = '';
            return;
        }
        
        if (p1 === p2) {
            passwordMatch.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i> Les mots de passe correspondent';
            passwordMatch.className = 'text-success small mt-1';
        } else {
            passwordMatch.innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger"></i> Les mots de passe ne correspondent pas';
            passwordMatch.className = 'text-danger small mt-1';
        }
    }

    motPasse.addEventListener('input', checkPasswordMatch);
    confirmerMotPasse.addEventListener('input', checkPasswordMatch);

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const p1 = motPasse.value;
        const p2 = confirmerMotPasse.value;
        
        if (p1 !== p2) {
            e.preventDefault();
            alert('Les mots de passe ne correspondent pas !');
            return;
        }
        
        if (p1.length < 6) {
            e.preventDefault();
            alert('Le mot de passe doit contenir au moins 6 caractères !');
            return;
        }
    });
</script>

</body>
</html>