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
            AES-256 Encryption
        </div>
        <h1>
            Secure Your Conversations with<br>
            <span class="gradient-text">AES-256 Encryption</span>
        </h1>
        <p>
            Every message is encrypted with AES-256 before it is stored in the database. 
            Each message gets its own random IV, so identical messages never look the same.
            Only the sender and the recipient can open a conversation.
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
                <span class="stat-number">CBC</span>
                <span class="stat-label">Cipher Mode</span>
            </div>
            <div class="stat">
                <span class="stat-number">16-byte</span>
                <span class="stat-label">Random IV</span>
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
                    <div class="message-content">Absolutely! AES-256 encryption 🔐</div>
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
                <h3>Unique Key per Chat</h3>
                <p>A separate 256-bit key is derived for every pair of users, so each conversation is encrypted independently.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>AES-256 Encryption</h3>
                <p>AES-256 in CBC mode with a fresh random IV for every message.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-user-lock"></i>
                </div>
                <h3>Secure Login</h3>
                <p>Passwords are hashed with bcrypt and every database query uses prepared statements.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-hard-drive"></i>
                </div>
                <h3>Encrypted Storage</h3>
                <p>Only ciphertext is saved in the MySQL database, never the plain message.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-rotate"></i>
                </div>
                <h3>Live Updates</h3>
                <p>New messages appear automatically; the chat refreshes every few seconds.</p>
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

    <!-- Key Generation Section -->
    <section id="security" class="section">
        <h2><i class="fas fa-lock"></i> Key Generation Implementation</h2>
        <div class="two-column">
            <div>
                <div class="step">
                    <b>Step 1:</b> When two users open a chat, a conversation ID is built from their two user IDs (smaller ID first).
                </div>
                <div class="step">
                    <b>Step 2:</b> SHA-256 is applied to that ID plus a secret salt, giving a 256-bit AES key.
                </div>
                <div class="step">
                    <b>Step 3:</b> Both users derive the same key this way, so the key itself is never stored in the database.
                </div>
                <div class="step">
                    <b>Step 4:</b> Every message also gets a fresh random 16-byte IV.
                </div>
                <div class="step">
                    <b>Step 5:</b> The IV is saved with the ciphertext and used again to decrypt the message.
                </div>
                <div class="step">
                    <b>Result:</b> Both users can read the chat, and the database holds only ciphertext.
                </div>
            </div>
            <div class="encryption-diagram">
                <div class="diagram-node">
                    <i class="fas fa-user"></i>
                    <span>User A</span>
                </div>
                <div class="diagram-arrow">
                    <i class="fas fa-arrow-right"></i> Plain Message
                </div>
                <div class="diagram-node">
                    <i class="fas fa-server"></i>
                    <span>Server</span>
                </div>
                <div class="diagram-arrow">
                    <i class="fas fa-arrow-right"></i> Decrypted Message
                </div>
                <div class="diagram-node">
                    <i class="fas fa-user"></i>
                    <span>User B</span>
                </div>
                <div class="encryption-lock">
                    <i class="fas fa-lock"></i>
                    <span>AES-256 Encrypted in Database</span>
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
            <b>Step 2:</b> PHP encrypts it with OpenSSL using AES-256-CBC and a random IV.
        </div>
        <div class="step">
            <b>Step 3:</b> The IV and ciphertext are joined and Base64-encoded.
        </div>
        <div class="step">
            <b>Step 4:</b> Encrypted text is stored inside MySQL database.
        </div>
        <div class="step">
            <b>Step 5:</b> When the chat is opened, PHP splits off the IV and decrypts the message.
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
        <div class="step">4. A 256-bit AES key is derived for the pair of users</div>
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
        <p>Information Security Mini Project | Secure Chat Application | Built with AES-256 Encryption</p>
        <p style="margin-top: 10px;">&copy; 2024 SecureChat. All rights reserved.</p>
    </footer>
</body>
</html>