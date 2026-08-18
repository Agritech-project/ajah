<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AgriTech | Settings</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link rel="stylesheet" href="../Assets/settings.css">
</head>
<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo"><i class="fa-solid fa-leaf"></i> <span>Agri<b>Tech</b></span></div>

        <ul class="nav-list">
            <li><i class="fa-solid fa-house"></i> Overview</li>
            <li><i class="fa-solid fa-truck-fast"></i> Pending Orders</li>
            <li><i class="fa-solid fa-clock-rotate-left"></i> Order History</li>
            <li><i class="fa-solid fa-store"></i> Marketplace</li>
            <li><i class="fa-solid fa-envelope"></i> Messages</li>
            <li class="active"><i class="fa-solid fa-gear"></i> Settings</li>
        </ul>

        <div class="sidebar-profile">
            <img id="buyer-avatar" src="https://api.dicebear.com/9.x/initials/svg?seed=Buyer" alt="">
            <div>
                <b id="sidebar-name">—</b>
                <small>Buyer</small>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <header class="topbar">
            <div>
                <h1>Settings</h1>
                <p>Manage your profile, security, and delivery details.</p>
            </div>
            <a href="buyer-dashboard.php" class="icon-btn" title="Back to dashboard">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </header>

        <p id="page-status" class="status-msg" role="status"></p>

        <div class="settings-grid">

            <!-- PROFILE -->
            <section class="panel">
                <div class="panel-header"><h3>Profile</h3></div>

                <form id="profile-form" class="settings-form">
                    <div class="form-row">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="fullName" required>
                    </div>

                    <div class="form-row two-col">
                        <div>
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div>
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                    </div>

                    <div class="form-footer">
                        <span id="profile-msg" class="form-msg"></span>
                        <button type="submit" class="btn-primary">Save Changes</button>
                    </div>
                </form>
            </section>

            <!-- PASSWORD -->
            <section class="panel">
                <div class="panel-header"><h3>Change Password</h3></div>

                <form id="password-form" class="settings-form">
                    <div class="form-row">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword" name="currentPassword" required>
                    </div>

                    <div class="form-row two-col">
                        <div>
                            <label for="newPassword">New Password</label>
                            <input type="password" id="newPassword" name="newPassword" minlength="8" required>
                        </div>
                        <div>
                            <label for="confirmPassword">Confirm New Password</label>
                            <input type="password" id="confirmPassword" name="confirmPassword" minlength="8" required>
                        </div>
                    </div>

                    <div class="form-footer">
                        <span id="password-msg" class="form-msg"></span>
                        <button type="submit" class="btn-primary">Update Password</button>
                    </div>
                </form>
            </section>

            <!-- NOTIFICATIONS -->
            <section class="panel">
                <div class="panel-header"><h3>Notification Preferences</h3></div>

                <div class="toggle-row">
                    <div>
                        <h5>Email updates</h5>
                        <p>Get an email whenever an order's delivery status changes.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" id="notify-email">
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="toggle-row">
                    <div>
                        <h5>SMS updates</h5>
                        <p>Get a text message for major delivery milestones.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" id="notify-sms">
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="form-footer">
                    <span id="notify-msg" class="form-msg"></span>
                    <button type="button" id="notify-save" class="btn-primary">Save Preferences</button>
                </div>
            </section>

            <!-- ADDRESSES -->
            <section class="panel">
                <div class="panel-header">
                    <h3>Delivery Addresses</h3>
                    <button type="button" id="add-address-btn" class="link-btn"><i class="fa-solid fa-plus"></i> Add address</button>
                </div>

                <div id="address-list" class="address-list">
                    <p class="empty-msg">Loading addresses…</p>
                </div>

                <form id="address-form" class="settings-form hidden">
                    <div class="form-row two-col">
                        <div>
                            <label for="addr-label">Label</label>
                            <input type="text" id="addr-label" placeholder="e.g. Home, Farm Store" required>
                        </div>
                        <div>
                            <label for="addr-phone">Contact Phone</label>
                            <input type="tel" id="addr-phone" required>
                        </div>
                    </div>
                    <div class="form-row two-col">
                        <div>
                            <label for="addr-line">Address</label>
                            <input type="text" id="addr-line" placeholder="Street, quarter" required>
                        </div>
                        <div>
                            <label for="addr-city">City</label>
                            <input type="text" id="addr-city" required>
                        </div>
                    </div>
                    <div class="form-footer">
                        <span id="address-msg" class="form-msg"></span>
                        <button type="button" id="cancel-address" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Save Address</button>
                    </div>
                </form>
            </section>

        </div>

    </main>
</div>

<script src="settings.js"></script>
</body>
</html>ce4c055278ee2a7d43ff9b225b73a665
