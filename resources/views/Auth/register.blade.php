<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Étudiant - Centre de Formation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .register-container {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
        }
        .form-container {
            backdrop-filter: blur(5px);
            background-color: rgba(255, 255, 255, 0.92);
        }
        .input-field:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
            border-color: #6366f1;
        }
        .password-strength {
            height: 4px;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="register-container absolute inset-0"></div>

    <div class="w-full max-w-md z-10 transform transition-all duration-300 hover:scale-[1.01]">
        <div class="form-container rounded-xl shadow-2xl overflow-hidden border border-gray-100">
            <div class="p-8">
                <div class="text-center mb-8">
                    <i class="fas fa-user-graduate text-5xl text-indigo-600 mb-4"></i>
                    <h2 class="text-3xl font-bold text-gray-800">Inscription Étudiant</h2>
                    <p class="text-gray-600 mt-2">Créez votre compte en quelques secondes</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Nom Complet -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="name" name="name" placeholder="Jean Dupont" required
                                   class="input-field pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition">
                        </div>
                    </div>

                    <!-- Téléphone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone-alt text-gray-400"></i>
                            </div>
                            <input type="text" id="phone" name="phone" placeholder="0612345678" required
                                   class="input-field pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Format: 0612345678 (sans espaces)</p>
                    </div>

                    <!-- Code Secret -->
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Code secret</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="code" name="code" placeholder="••••••••" required
                                   class="input-field pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition"
                                   onkeyup="checkPasswordStrength(this.value)">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer" onclick="togglePassword('code')">
                                <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                            </div>
                        </div>
                        <div class="mt-1 flex space-x-1">
                            <div id="strength-bar-1" class="password-strength w-full bg-gray-200 rounded-full"></div>
                            <div id="strength-bar-2" class="password-strength w-full bg-gray-200 rounded-full"></div>
                            <div id="strength-bar-3" class="password-strength w-full bg-gray-200 rounded-full"></div>
                            <div id="strength-bar-4" class="password-strength w-full bg-gray-200 rounded-full"></div>
                        </div>
                    </div>

                    <!-- Confirmation Code -->
                    <div>
                        <label for="code_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmation code</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="code_confirmation" name="code_confirmation" placeholder="••••••••" required
                                   class="input-field pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer" onclick="togglePassword('code_confirmation')">
                                <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Conditions -->
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" required
                                   class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="terms" class="font-medium text-gray-700">J'accepte les <a href="#" class="text-indigo-600 hover:text-indigo-500">conditions d'utilisation</a></label>
                            <p class="text-gray-500">En créant un compte, vous acceptez notre politique de confidentialité.</p>
                        </div>
                    </div>

                    <!-- Bouton S'inscrire -->
                    <div>
                        <button type="submit"
                                class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition transform hover:-translate-y-0.5">
                            <i class="fas fa-user-plus mr-2"></i> S'inscrire
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Déjà un compte ?
                        <a href="{{ route('login.form') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Se connecter</a>
                    </p>
                </div>
            </div>

            <!-- Footer du formulaire -->
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-200">
                <div class="text-center text-xs text-gray-500">
                    <p>En cas de problème, contactez le <a href="tel:+212600000000" class="font-medium text-gray-600 hover:text-gray-500">support technique</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Afficher/masquer le mot de passe
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.querySelector('i');
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Indicateur de force du mot de passe
        function checkPasswordStrength(password) {
            const strengthBars = [
                document.getElementById('strength-bar-1'),
                document.getElementById('strength-bar-2'),
                document.getElementById('strength-bar-3'),
                document.getElementById('strength-bar-4')
            ];

            // Réinitialiser
            strengthBars.forEach(bar => {
                bar.classList.remove('bg-red-500', 'bg-yellow-400', 'bg-green-500');
                bar.classList.add('bg-gray-200');
            });

            if (password.length === 0) return;

            // Calcul de la force (simplifié)
            let strength = 0;
            if (password.length > 5) strength++;
            if (password.length > 7) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            // Appliquer les couleurs
            for (let i = 0; i < strength && i < 4; i++) {
                strengthBars[i].classList.remove('bg-gray-200');
                if (strength <= 2) {
                    strengthBars[i].classList.add('bg-red-500');
                } else if (strength <= 3) {
                    strengthBars[i].classList.add('bg-yellow-400');
                } else {
                    strengthBars[i].classList.add('bg-green-500');
                }
            }
        }
    </script>
</body>
</html>
