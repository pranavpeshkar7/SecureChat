<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureChat - Encrypted Messaging Platform</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
            <span>SecureChat</span>
        </div>
        <div class="nav-links">
            <a href="#features">Features</a>
            <a href="#security">Security</a>
            <a href="#about">About</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn-login">Dashboard</a>
                <a href="logout.php" class="btn-signup">Logout</a>
            <?php else: ?>
                <a href="index.php" class="btn-login">Login</a>
                <a href="signup.php" class="btn-signup">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-badge">
            <i class="fas fa-lock"></i>
            Military-Grade Encryption
        </div>
        <h1>
            Secure Your Conversations with<br>
            <span class="gradient-text">RSA + AES Encryption</span>
        </h1>
        <p>
            Experience the most secure chat application with end-to-end encryption. 
            Your messages are protected with RSA key exchange and AES-256 encryption.
            No one can read your messages except you and your recipient.
        </p>
        <div class="hero-buttons">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn-primary">
                    <i class="fas fa-comment"></i>
                    Go to Dashboard
                </a>
            <?php else: ?>
                <a href="signup.php" class="btn-primary">
                    <i class="fas fa-rocket"></i>
                    Get Started Free
                </a>
                <a href="#features" class="btn-secondary">
                    <i class="fas fa-play"></i>
                    Watch Demo
                </a>
            <?php endif; ?>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <span class="stat-number">256-bit</span>
                <span class="stat-label">AES Encryption</span>
            </div>
            <div class="stat">
                <span class="stat-number">2048-bit</span>
                <span class="stat-label">RSA Keys</span>
            </div>
            <div class="stat">
                <span class="stat-number">100%</span>
                <span class="stat-label">Private</span>
            </div>
        </div>

        <!-- Chat Preview -->
        <div class="chat-preview">
            <div class="chat-header">
                <i class="fas fa-lock"></i>
                <span>Encrypted Chat</span>
            </div>
            <div class="chat-messages">
                <div class="message received">
                    <div class="message-content">Hey! Is this secure?</div>
                    <div class="message-time">Just now</div>
                </div>
                <div class="message sent">
                    <div class="message-content">Absolutely! RSA + AES encryption 🔐</div>
                    <div class="message-time">Just now</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section">
        <h2><i class="fas fa-star"></i> Powerful Features</h2>
        <p>Everything you need for private and secure messaging</p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-key"></i>
                </div>
                <h3>RSA Key Exchange</h3>
                <p>Secure key exchange using 2048-bit RSA encryption. Your keys are generated and stored locally.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>AES-256 Encryption</h3>
                <p>Military-grade AES-256 GCM mode encryption for all your messages and files.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-user-secret"></i>
                </div>
                <h3>Private & Anonymous</h3>
                <p>No metadata collection. Your conversations are yours alone.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Self-Destructing Messages</h3>
                <p>Set messages to auto-delete after being read for extra privacy.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-database"></i>
                </div>
                <h3>End-to-End Encrypted</h3>
                <p>Messages are encrypted on your device and decrypted only on recipient's device.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Cross-Platform</h3>
                <p>Access your secure chats from any device with a modern browser.</p>
            </div>
        </div>
    </section>

    <!-- RSA Implementation Section -->
    <section id="security" class="section">
        <h2><i class="fas fa-lock"></i> RSA Key Exchange Implementation</h2>
        <div class="two-column">
            <div>
                <div class="step">
                    <b>Step 1:</b> When a user signs up, RSA public key and private key are generated using Python.
                </div>
                <div class="step">
                    <b>Step 2:</b> Public key and private key are stored in database.
                </div>
                <div class="step">
                    <b>Step 3:</b> When User A chats with User B, User B's public key is used.
                </div>
                <div class="step">
                    <b>Step 4:</b> AES secret key is encrypted using RSA public key.
                </div>
                <div class="step">
                    <b>Step 5:</b> Receiver decrypts that AES key using RSA private key.
                </div>
                <div class="step">
                    <b>Result:</b> Secure key exchange happens safely.
                </div>
            </div>
            <div class="encryption-diagram">
                <div class="diagram-node">
                    <i class="fas fa-user"></i>
                    <span>User A</span>
                </div>
                <div class="diagram-arrow">
                    <i class="fas fa-arrow-right"></i> RSA Public Key
                </div>
                <div class="diagram-node">
                    <i class="fas fa-server"></i>
                    <span>Server</span>
                </div>
                <div class="diagram-arrow">
                    <i class="fas fa-arrow-right"></i> AES Key (RSA Encrypted)
                </div>
                <div class="diagram-node">
                    <i class="fas fa-user"></i>
                    <span>User B</span>
                </div>
                <div class="encryption-lock">
                    <i class="fas fa-lock"></i>
                    <span>AES-256 Encrypted Messages</span>
                </div>
            </div>
        </div>
    </section>

    <!-- AES Implementation Section -->
    <section class="section">
        <h2><i class="fas fa-shield-alt"></i> AES Message Encryption Implementation</h2>
        <div class="step">
            <b>Step 1:</b> Sender types message in chat box.
        </div>
        <div class="step">
            <b>Step 2:</b> PHP sends message to Python AES encryption script.
        </div>
        <div class="step">
            <b>Step 3:</b> Message is converted into encrypted ciphertext.
        </div>
        <div class="step">
            <b>Step 4:</b> Encrypted text is stored inside MySQL database.
        </div>
        <div class="step">
            <b>Step 5:</b> When receiver opens chat, ciphertext is decrypted back into original message.
        </div>
        <div class="step">
            <b>Result:</b> Messages remain confidential and secure.
        </div>
    </section>

    <!-- Working Flow Section -->
    <section id="about" class="section">
        <h2><i class="fas fa-sitemap"></i> Complete Working Flow</h2>
        <div class="step">1. User Signup/Login using PHP + MySQL</div>
        <div class="step">2. Dashboard shows all registered users</div>
        <div class="step">3. User selects friend to chat</div>
        <div class="step">4. RSA securely exchanges AES key</div>
        <div class="step">5. AES encrypts all chat messages</div>
        <div class="step">6. Messages are stored privately in database</div>
        <div class="step">7. Only sender and receiver can view their chats</div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Ready to Secure Your Conversations?</h2>
        <p>Join users who trust SecureChat for their private communications.</p>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="btn-primary">Go to Dashboard</a>
        <?php else: ?>
            <a href="signup.php" class="btn-primary">Create Free Account</a>
            <a href="index.php" class="btn-secondary">Login to Account</a>
        <?php endif; ?>
    </section>

    <!-- Footer -->
    <footer>
        <p>Information Security Mini Project | Secure Chat Application | Built with RSA + AES Encryption</p>
        <p style="margin-top: 10px;">&copy; 2024 SecureChat. All rights reserved.</p>
    </footer>
</body>
</html>