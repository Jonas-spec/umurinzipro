<!-- resources/views/settings.blade.php -->
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8" />
<title>IVARA Platform Settings</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

<style>
    body {
        background-color: #f8f9fa;
        transition: background-color 0.3s, color 0.3s;
    }
    .tab-content { margin-top: 20px; }
    .settings-section {
        background: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    .form-group { margin-bottom: 15px; }
    .nav-link i { margin-right: 8px; }
    .tab-pane h5 { margin-bottom: 20px; }

    /* Dark Mode */
    body.dark-mode { background-color: #121212; color: #eee; }

    /* RTL Support */
    [dir="rtl"] { direction: rtl; text-align: right; }

    /* Live preview box (desktop) */
    #live-preview {
        position: fixed;
        top: 100px;
        right: 20px;
        width: 300px;
        background: #fff;
        border: 1px solid #ddd;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        font-size: 0.9rem;
        max-height: 70vh;
        overflow-y: auto;
        z-index: 999;
    }
    /* For small screens, preview at bottom (hidden, use modal instead) */
    @media (max-width: 992px) {
        #live-preview { display: none; }
        #openPreviewBtn { display: inline-flex; }
    }

    /* Language / Direction toggles */
    #lang-dir-switcher {
        position: fixed;
        top: 10px;
        right: 20px;
        z-index: 1000;
        display: flex;
        gap: 10px;
    }

    /* Simple spinner in Save button when submitting via AJAX */
    .btn .spinner-border { vertical-align: text-bottom; }

    /* Small helper */
    #openPreviewBtn { display:none; position: fixed; bottom: 90px; right: 20px; z-index: 1000; }
</style>
</head>
<body>

{{-- Requested includes (added without changing your structure) --}}

<!-- Top-right language & direction controls -->
<div id="lang-dir-switcher" class="btn-group" role="group" aria-label="Language and Direction Switcher">
    <select id="language-select" class="form-select form-select-sm" aria-label="Language select" style="width:140px;">
        <option value="en">English</option>
        <option value="rw">Kinyarwanda</option>
        <option value="sw">Kiswahili</option>
        <option value="fr">Français</option>
    </select>
    <button id="dir-toggle" class="btn btn-outline-secondary btn-sm" title="Toggle LTR / RTL">LTR</button>
</div>


<!-- Mobile open preview floating button -->
<button id="openPreviewBtn" type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal">
    <i class="fa fa-eye"></i> <span data-i18n="preview_title">Live Preview</span>
</button>

<div class="container mt-5 mb-5">
    <h2 class="text-center mb-4" id="page-title">IVARA Platform Settings</h2>

    <form id="settings-form" method="POST" action="{{ route('settings.update') }}">
        @csrf
        <div class="row">
            <!-- Navigation -->
            <div class="col-lg-3 mb-3">
                <ul class="nav flex-column nav-pills" id="settings-tabs" role="tablist" aria-orientation="vertical">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="pill" href="#profile" role="tab"><i class="fa fa-user-cog"></i> <span data-i18n="nav_profile">User & Roles</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#subscription" role="tab"><i class="fa fa-credit-card"></i> <span data-i18n="nav_subscription">Subscription</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#business" role="tab"><i class="fa fa-briefcase"></i> <span data-i18n="nav_business">Business</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#devices" role="tab"><i class="fa fa-mobile-alt"></i> <span data-i18n="nav_devices">Devices</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#repairs" role="tab"><i class="fa fa-tools"></i> <span data-i18n="nav_repairs">Repairs</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#communication" role="tab"><i class="fa fa-envelope"></i> <span data-i18n="nav_communication">Communication</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#commission" role="tab"><i class="fa fa-hand-holding-usd"></i> <span data-i18n="nav_commission">Commissions</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#reports" role="tab"><i class="fa fa-file-alt"></i> <span data-i18n="nav_reports">Reports</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#marketing" role="tab"><i class="fa fa-bullhorn"></i> <span data-i18n="nav_marketing">Marketing</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#meetings" role="tab"><i class="fa fa-calendar-check"></i> <span data-i18n="nav_meetings">Meetings</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#stock" role="tab"><i class="fa fa-boxes"></i> <span data-i18n="nav_stock">Stock</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#account" role="tab"><i class="fa fa-user-times"></i> <span data-i18n="nav_account">Account</span></a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#feedback" role="tab"><i class="fa fa-comments"></i> <span data-i18n="nav_feedback">Feedback</span></a></li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div class="col-lg-6">
                <div class="tab-content">
                    <!-- Profile -->
                    <div class="tab-pane fade show active settings-section" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <h5><i class="fa fa-user-cog"></i> <span data-i18n="profile_title">User Profile & Roles</span></h5>
                        <div class="form-group">
                            <label for="name" data-i18n="label_name">User Name</label>
                            <input type="text" id="name" name="name" class="form-control live-input" value="{{ old('name') }}" placeholder="Enter full name" />
                        </div>
                        <div class="form-group">
                            <label for="role" data-i18n="label_role">Role</label>
                            <select id="role" name="role" class="form-control live-input">
                                @foreach(['Admin','Manager','Supervisor','Technician','Mechanician','Businessperson','Craftsperson','Mediator','Tailor','Client'] as $role)
                                    <option value="{{ $role }}" @if(old('role') == $role) selected @endif>{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="email" data-i18n="label_email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control live-input" value="{{ old('email') }}" placeholder="Enter email" />
                        </div>
                        <div class="form-group">
                            <label for="phone" data-i18n="label_phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control live-input" value="{{ old('phone') }}" placeholder="Enter phone number" />
                        </div>
                    </div>

                    <!-- Subscription -->
                    <div class="tab-pane fade settings-section" id="subscription" role="tabpanel">
                        <h5><i class="fa fa-credit-card"></i> <span data-i18n="subscription_title">Subscription Settings</span></h5>
                        <div class="form-group">
                            <label for="subscription_type" data-i18n="label_subscription_type">Subscription Type</label>
                            <select id="subscription_type" name="subscription_type" class="form-control live-input">
                                <option value="monthly" selected>Monthly</option>
                                <option value="yearly">Yearly</option>
                                <option value="custom">Custom</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="payment_status" data-i18n="label_payment_status">Payment Status</label>
                            <select id="payment_status" name="payment_status" class="form-control live-input">
                                <option value="active" selected>Active</option>
                                <option value="pending">Pending</option>
                                <option value="expired">Expired</option>
                            </select>
                        </div>
                    </div>

                    <!-- Business -->
                    <div class="tab-pane fade settings-section" id="business" role="tabpanel">
                        <h5><i class="fa fa-briefcase"></i> <span data-i18n="business_title">Business & Team</span></h5>
                        <div class="form-group">
                            <label for="business_name" data-i18n="label_business_name">Business Name</label>
                            <input type="text" id="business_name" name="business_name" class="form-control live-input" value="{{ old('business_name') }}" placeholder="Enter business name" />
                        </div>
                        <div class="form-group">
                            <label for="team_members" data-i18n="label_team_members">Team Members</label>
                            <input type="number" id="team_members" name="team_members" class="form-control live-input" value="{{ old('team_members') }}" placeholder="Number of team members" />
                        </div>
                    </div>

                    <!-- Devices -->
                    <div class="tab-pane fade settings-section" id="devices" role="tabpanel">
                        <h5><i class="fa fa-mobile-alt"></i> <span data-i18n="devices_title">Devices & Materials</span></h5>
                        <div class="form-group">
                            <label for="track_stolen" data-i18n="label_track_stolen">Track Stolen Devices</label>
                            <select id="track_stolen" name="track_stolen" class="form-control live-input">
                                <option value="enabled" selected>Enabled</option>
                                <option value="disabled">Disabled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Repairs -->
                    <div class="tab-pane fade settings-section" id="repairs" role="tabpanel">
                        <h5><i class="fa fa-tools"></i> <span data-i18n="repairs_title">Repair & Booking Settings</span></h5>
                        <div class="form-group">
                            <label for="repair_tracking" data-i18n="label_repair_tracking">Enable Repair Tracking</label>
                            <select id="repair_tracking" name="repair_tracking" class="form-control live-input">
                                <option value="yes" selected>Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>

                    <!-- Communication -->
                    <div class="tab-pane fade settings-section" id="communication" role="tabpanel">
                        <h5><i class="fa fa-envelope"></i> <span data-i18n="communication_title">Communication</span></h5>
                        <div class="form-group">
                            <label for="notification_type" data-i18n="label_notification_type">Receive Notifications</label>
                            <select id="notification_type" name="notification_type" class="form-control live-input">
                                <option value="email" selected>Email</option>
                                <option value="sms">SMS</option>
                                <option value="in-app">In-App</option>
                                <option value="all">All</option>
                            </select>
                        </div>
                    </div>

                    <!-- Commission -->
                    <div class="tab-pane fade settings-section" id="commission" role="tabpanel">
                        <h5><i class="fa fa-hand-holding-usd"></i> <span data-i18n="commission_title">Connections & Commissions</span></h5>
                        <div class="form-group">
                            <label for="mediator_commission" data-i18n="label_mediator_commission">Mediator Commission %</label>
                            <input type="number" id="mediator_commission" name="mediator_commission" class="form-control live-input" value="{{ old('mediator_commission') }}" placeholder="e.g. 10" />
                        </div>
                    </div>

                    <!-- Reports -->
                    <div class="tab-pane fade settings-section" id="reports" role="tabpanel">
                        <h5><i class="fa fa-file-alt"></i> <span data-i18n="reports_title">Reports & Invoicing</span></h5>
                        <div class="form-group">
                            <label for="report_frequency" data-i18n="label_report_frequency">Generate Reports</label>
                            <select id="report_frequency" name="report_frequency" class="form-control live-input">
                                <option value="daily" selected>Daily</option>
                                <option value="monthly">Monthly</option>
                                <option value="custom">Custom</option>
                            </select>
                        </div>
                    </div>

                    <!-- Marketing -->
                    <div class="tab-pane fade settings-section" id="marketing" role="tabpanel">
                        <h5><i class="fa fa-bullhorn"></i> <span data-i18n="marketing_title">E-Marketing & E-Learning</span></h5>
                        <div class="form-group">
                            <label for="elearning" data-i18n="label_elearning">Enable E-learning</label>
                            <select id="elearning" name="elearning" class="form-control live-input">
                                <option value="yes" selected>Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>

                    <!-- Meetings -->
                    <div class="tab-pane fade settings-section" id="meetings" role="tabpanel">
                        <h5><i class="fa fa-calendar-check"></i> <span data-i18n="meetings_title">Meeting Management</span></h5>
                        <div class="form-group">
                            <label for="meeting_alert" data-i18n="label_meeting_alert">Schedule Meeting Alerts</label>
                            <input type="time" id="meeting_alert" name="meeting_alert" class="form-control live-input" value="{{ old('meeting_alert') }}" />
                        </div>
                    </div>

                    <!-- Stock -->
                    <div class="tab-pane fade settings-section" id="stock" role="tabpanel">
                        <h5><i class="fa fa-boxes"></i> <span data-i18n="stock_title">Stock Management</span></h5>
                        <div class="form-group">
                            <label for="stock_alerts" data-i18n="label_stock_alerts">Enable Stock Alerts</label>
                            <select id="stock_alerts" name="stock_alerts" class="form-control live-input">
                                <option value="yes" selected>Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>

                    <!-- Account -->
                    <div class="tab-pane fade settings-section" id="account" role="tabpanel">
                        <h5><i class="fa fa-user-times"></i> <span data-i18n="account_title">Account Activity</span></h5>
                        <div class="form-group">
                            <label for="deactivate_days" data-i18n="label_deactivate_days">Auto-deactivate Inactive Accounts (days)</label>
                            <input type="number" id="deactivate_days" name="deactivate_days" class="form-control live-input" value="{{ old('deactivate_days') }}" placeholder="e.g. 30" />
                        </div>
                    </div>

                    <!-- Feedback -->
                    <div class="tab-pane fade settings-section" id="feedback" role="tabpanel">
                        <h5><i class="fa fa-comments"></i> <span data-i18n="feedback_title">User Feedback</span></h5>
                        <div class="form-group">
                            <label for="feedback_enabled" data-i18n="label_feedback_enabled">Enable Feedback Collection</label>
                            <select id="feedback_enabled" name="feedback_enabled" class="form-control live-input">
                                <option value="yes" selected>Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group mt-4 text-end">
                        <button type="submit" id="submit-btn" class="btn btn-primary">
                            <span class="me-2"><i class="fa fa-save"></i></span>
                            <span data-i18n="btn_save">Save Settings</span>
                            <span id="submit-spinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Live Preview (desktop) -->
            <div class="col-lg-3 d-none d-lg-block">
                <div id="live-preview">
                    <h6><i class="fa fa-eye"></i> <span data-i18n="preview_title">Live Preview</span></h6>
                    <hr />
                    <div id="preview-content">
                        <p><strong data-i18n="preview_name">User Name:</strong> <span id="preview-name">-</span></p>
                        <p><strong data-i18n="preview_role">Role:</strong> <span id="preview-role">-</span></p>
                        <p><strong data-i18n="preview_email">Email:</strong> <span id="preview-email">-</span></p>
                        <p><strong data-i18n="preview_phone">Phone:</strong> <span id="preview-phone">-</span></p>
                        <hr />
                        <p><strong data-i18n="preview_subscription_type">Subscription:</strong> <span id="preview-subscription_type">-</span></p>
                        <p><strong data-i18n="preview_payment_status">Payment Status:</strong> <span id="preview-payment_status">-</span></p>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Bootstrap Modal for mobile live preview -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-end">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title"><i class="fa fa-eye"></i> <span data-i18n="preview_title">Live Preview</span></h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div>
                        <p><strong data-i18n="preview_name">User Name:</strong> <span id="m-preview-name">-</span></p>
                        <p><strong data-i18n="preview_role">Role:</strong> <span id="m-preview-role">-</span></p>
                        <p><strong data-i18n="preview_email">Email:</strong> <span id="m-preview-email">-</span></p>
                        <p><strong data-i18n="preview_phone">Phone:</strong> <span id="m-preview-phone">-</span></p>
                        <hr />
                        <p><strong data-i18n="preview_subscription_type">Subscription:</strong> <span id="m-preview-subscription_type">-</span></p>
                        <p><strong data-i18n="preview_payment_status">Payment Status:</strong> <span id="m-preview-payment_status">-</span></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11000">
        <div id="toast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toast-message"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
(() => {
    const langTexts = {
        en: {
            nav_profile: "User & Roles",
            nav_subscription: "Subscription",
            nav_business: "Business",
            nav_devices: "Devices",
            nav_repairs: "Repairs",
            nav_communication: "Communication",
            nav_commission: "Commissions",
            nav_reports: "Reports",
            nav_marketing: "Marketing",
            nav_meetings: "Meetings",
            nav_stock: "Stock",
            nav_account: "Account",
            nav_feedback: "Feedback",
            page_title: "IVARA Platform Settings",
            profile_title: "User Profile & Roles",
            label_name: "User Name",
            label_role: "Role",
            label_email: "Email Address",
            label_phone: "Phone Number",
            subscription_title: "Subscription Settings",
            label_subscription_type: "Subscription Type",
            label_payment_status: "Payment Status",
            business_title: "Business & Team",
            label_business_name: "Business Name",
            label_team_members: "Team Members",
            devices_title: "Devices & Materials",
            label_track_stolen: "Track Stolen Devices",
            repairs_title: "Repair & Booking Settings",
            label_repair_tracking: "Enable Repair Tracking",
            communication_title: "Communication",
            label_notification_type: "Receive Notifications",
            commission_title: "Connections & Commissions",
            label_mediator_commission: "Mediator Commission %",
            reports_title: "Reports & Invoicing",
            label_report_frequency: "Generate Reports",
            marketing_title: "E-Marketing & E-Learning",
            label_elearning: "Enable E-learning",
            meetings_title: "Meeting Management",
            label_meeting_alert: "Schedule Meeting Alerts",
            stock_title: "Stock Management",
            label_stock_alerts: "Enable Stock Alerts",
            account_title: "Account Activity",
            label_deactivate_days: "Auto-deactivate Inactive Accounts (days)",
            feedback_title: "User Feedback",
            label_feedback_enabled: "Enable Feedback Collection",
            btn_save: "Save Settings",
            preview_title: "Live Preview",
            preview_name: "User Name:",
            preview_role: "Role:",
            preview_email: "Email:",
            preview_phone: "Phone:",
            preview_subscription_type: "Subscription:",
            preview_payment_status: "Payment Status:",
            toast_success: "Settings saved successfully!",
            toast_error: "Failed to save settings.",
            btn_ltr: "LTR",
            btn_rtl: "RTL"
        },
        fr: {
            nav_profile: "Utilisateur & Rôles",
            nav_subscription: "Abonnement",
            nav_business: "Entreprise",
            nav_devices: "Appareils",
            nav_repairs: "Réparations",
            nav_communication: "Communication",
            nav_commission: "Commissions",
            nav_reports: "Rapports",
            nav_marketing: "Marketing",
            nav_meetings: "Réunions",
            nav_stock: "Stock",
            nav_account: "Compte",
            nav_feedback: "Retour",
            page_title: "Paramètres de la plateforme IVARA",
            profile_title: "Profil Utilisateur & Rôles",
            label_name: "Nom d'utilisateur",
            label_role: "Rôle",
            label_email: "Adresse email",
            label_phone: "Numéro de téléphone",
            subscription_title: "Paramètres d'abonnement",
            label_subscription_type: "Type d'abonnement",
            label_payment_status: "Statut du paiement",
            business_title: "Entreprise & Équipe",
            label_business_name: "Nom de l'entreprise",
            label_team_members: "Membres de l'équipe",
            devices_title: "Appareils & Matériaux",
            label_track_stolen: "Suivre les appareils volés",
            repairs_title: "Paramètres de réparation & réservation",
            label_repair_tracking: "Activer le suivi des réparations",
            communication_title: "Communication",
            label_notification_type: "Recevoir les notifications",
            commission_title: "Connexions & Commissions",
            label_mediator_commission: "Commission du médiateur %",
            reports_title: "Rapports & Facturation",
            label_report_frequency: "Générer des rapports",
            marketing_title: "E-Marketing & E-Learning",
            label_elearning: "Activer E-learning",
            meetings_title: "Gestion des réunions",
            label_meeting_alert: "Planifier des alertes de réunion",
            stock_title: "Gestion des stocks",
            label_stock_alerts: "Activer les alertes de stock",
            account_title: "Activité du compte",
            label_deactivate_days: "Désactiver automatiquement les comptes inactifs (jours)",
            feedback_title: "Retour des utilisateurs",
            label_feedback_enabled: "Activer la collecte de feedback",
            btn_save: "Enregistrer les paramètres",
            preview_title: "Aperçu en direct",
            preview_name: "Nom d'utilisateur :",
            preview_role: "Rôle :",
            preview_email: "Email :",
            preview_phone: "Téléphone :",
            preview_subscription_type: "Abonnement :",
            preview_payment_status: "Statut du paiement :",
            toast_success: "Paramètres enregistrés avec succès !",
            toast_error: "Échec de l'enregistrement des paramètres.",
            btn_ltr: "LTR",
            btn_rtl: "RTL"
        },
        rw: {
            nav_profile: "Ukoresha & Inshingano",
            nav_subscription: "Itangazo ryo Kwiyandikisha",
            nav_business: "Ubucuruzi",
            nav_devices: "Ibikoresho",
            nav_repairs: "Isana",
            nav_communication: "Itumanaho",
            nav_commission: "Komisiyo",
            nav_reports: "Raporo",
            nav_marketing: "Iyagura",
            nav_meetings: "Inama",
            nav_stock: "Stoke",
            nav_account: "Konti",
            nav_feedback: "Ibyifuzo",
            page_title: "Amagenamiterere y'Urubuga IVARA",
            profile_title: "Umwirondoro w'Umukoresha & Inshingano",
            label_name: "Izina ry'Umukoresha",
            label_role: "Inshingano",
            label_email: "Aderesi ya Imeli",
            label_phone: "Numero ya Telefone",
            subscription_title: "Amagenamiterere yo Kwiyandikisha",
            label_subscription_type: "Ubwoko bw’Itangazo",
            label_payment_status: "Imiterere yo Kwishyura",
            business_title: "Ubucuruzi & Itsinda",
            label_business_name: "Izina ry'Ubucuruzi",
            label_team_members: "Abagize Itsinda",
            devices_title: "Ibikoresho & Ibikoresho bikoreshwa",
            label_track_stolen: "Gukurikirana Ibikoresho byibwe",
            repairs_title: "Amagenamiterere y’Isana & Itegeko",
            label_repair_tracking: "Gukurikirana Isana",
            communication_title: "Itumanaho",
            label_notification_type: "Uburyo bwo Kwakira Ubutumwa",
            commission_title: "Ubufatanye & Komisiyo",
            label_mediator_commission: "Komisiyo y'Umuhuza %",
            reports_title: "Raporo & Faturaziyo",
            label_report_frequency: "Kubyara Raporo",
            marketing_title: "Iyagura & Amasomo kuri Mudasobwa",
            label_elearning: "Gukoresha Amasomo kuri Mudasobwa",
            meetings_title: "Igenzamunsi ry’Inama",
            label_meeting_alert: "Igihe cyo Kwibutsa Inama",
            stock_title: "Kuyobora Stoke",
            label_stock_alerts: "Kumenyesha Stoke Yarangiye",
            account_title: "Ibikorerwa kuri Konti",
            label_deactivate_days: "Guhagarika Konti Zidakoreshwa (iminsi)",
            feedback_title: "Ibitekerezo by'Abakoresha",
            label_feedback_enabled: "Kwemera Gukusanya Ibitekerezo",
            btn_save: "Bika Amagenamiterere",
            preview_title: "Igaragaza mu Mpinduka",
            preview_name: "Izina ry'Umukoresha:",
            preview_role: "Inshingano:",
            preview_email: "Imeli:",
            preview_phone: "Telefone:",
            preview_subscription_type: "Kwiyandikisha:",
            preview_payment_status: "Imiterere yo Kwishyura:",
            toast_success: "Amagenamiterere yabitswe neza!",
            toast_error: "Kubika byanze.",
            btn_ltr: "LTR",
            btn_rtl: "RTL"
        },
        sw: {
            nav_profile: "Mtumiaji & Majukumu",
            nav_subscription: "Usajili",
            nav_business: "Biashara",
            nav_devices: "Vifaa",
            nav_repairs: "Matengenezo",
            nav_communication: "Mawasiliano",
            nav_commission: "Tume",
            nav_reports: "Ripoti",
            nav_marketing: "Uuzaji",
            nav_meetings: "Mikutano",
            nav_stock: "Hisa",
            nav_account: "Akaunti",
            nav_feedback: "Maoni",
            page_title: "Mipangilio ya Jukwaa la IVARA",
            profile_title: "Wasifu wa Mtumiaji & Majukumu",
            label_name: "Jina la Mtumiaji",
            label_role: "Jukumu",
            label_email: "Barua Pepe",
            label_phone: "Namba ya Simu",
            subscription_title: "Mipangilio ya Usajili",
            label_subscription_type: "Aina ya Usajili",
            label_payment_status: "Hali ya Malipo",
            business_title: "Biashara & Timu",
            label_business_name: "Jina la Biashara",
            label_team_members: "Wanatim",
            devices_title: "Vifaa & Nyenzo",
            label_track_stolen: "Fuatilia Vifaa Vilivyoibwa",
            repairs_title: "Mipangilio ya Matengenezo & Kuhifadhi",
            label_repair_tracking: "Washisha Ufuatiliaji wa Matengenezo",
            communication_title: "Mawasiliano",
            label_notification_type: "Pokea Arifa",
            commission_title: "Miungano & Tume",
            label_mediator_commission: "Asilimia ya Tume ya Mpatanishi",
            reports_title: "Ripoti & Ankara",
            label_report_frequency: "Zalisha Ripoti",
            marketing_title: "Uuzaji Mtandaoni & Elimu Mtandaoni",
            label_elearning: "Wezesha Elimu Mtandaoni",
            meetings_title: "Usimamizi wa Mikutano",
            label_meeting_alert: "Ratibu Vikumbusho vya Mikutano",
            stock_title: "Usimamizi wa Hisa",
            label_stock_alerts: "Wezesha Arifa za Hisa",
            account_title: "Shughuli za Akaunti",
            label_deactivate_days: "Sitisha Akaunti Zisizotumika (siku)",
            feedback_title: "Maoni ya Watumiaji",
            label_feedback_enabled: "Wezesha Ukusanyaji wa Maoni",
            btn_save: "Hifadhi Mipangilio",
            preview_title: "Mwonekano Hai",
            preview_name: "Jina la Mtumiaji:",
            preview_role: "Jukumu:",
            preview_email: "Barua Pepe:",
            preview_phone: "Simu:",
            preview_subscription_type: "Usajili:",
            preview_payment_status: "Hali ya Malipo:",
            toast_success: "Mipangilio imehifadhiwa!",
            toast_error: "Imeshindikana kuhifadhi.",
            btn_ltr: "LTR",
            btn_rtl: "RTL"
        }
    };

    // Persisted prefs
    const savedLang = localStorage.getItem('lang') || 'en';
    const savedDir  = localStorage.getItem('dir')  || 'ltr';

    // Apply persisted direction & language to UI
    const langSelect = document.getElementById('language-select');
    const dirBtn     = document.getElementById('dir-toggle');
    langSelect.value = savedLang;
    document.documentElement.setAttribute('dir', savedDir);
    dirBtn.textContent = savedDir === 'rtl' ? langTexts[savedLang].btn_ltr : langTexts[savedLang].btn_rtl;

    let currentLang = savedLang;

    // Translate all i18n nodes + placeholders
    function translatePage(lang) {
        const t = langTexts[lang] || langTexts.en;
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (t[key]) el.textContent = t[key];
        });

        // Headline
        document.getElementById('page-title').textContent = t.page_title;

        // Placeholders
        document.getElementById('name').placeholder = (
            lang === 'fr' ? "Entrez le nom complet" :
            lang === 'rw' ? "Andika izina ryuzuye" :
            lang === 'sw' ? "Weka jina kamili" :
            "Enter full name"
        );
        document.getElementById('email').placeholder = (
            lang === 'fr' ? "Entrez l'email" :
            lang === 'rw' ? "Andika imeli" :
            lang === 'sw' ? "Weka barua pepe" :
            "Enter email"
        );
        document.getElementById('phone').placeholder = (
            lang === 'fr' ? "Entrez le numéro de téléphone" :
            lang === 'rw' ? "Andika nimero ya telefone" :
            lang === 'sw' ? "Weka namba ya simu" :
            "Enter phone number"
        );
        document.getElementById('business_name').placeholder = (
            lang === 'fr' ? "Entrez le nom de l'entreprise" :
            lang === 'rw' ? "Andika izina rya biznesi" :
            lang === 'sw' ? "Weka jina la biashara" :
            "Enter business name"
        );
        document.getElementById('team_members').placeholder = (
            lang === 'fr' ? "Nombre de membres dans l'équipe" :
            lang === 'rw' ? "Umubare w'abagize itsinda" :
            lang === 'sw' ? "Idadi ya wanatim" :
            "Number of team members"
        );
        document.getElementById('mediator_commission').placeholder = (
            lang === 'fr' ? "ex. 10" :
            lang === 'rw' ? "urug. 10" :
            lang === 'sw' ? "mf. 10" :
            "e.g. 10"
        );
        document.getElementById('deactivate_days').placeholder = (
            lang === 'fr' ? "ex. 30" :
            lang === 'rw' ? "urug. 30" :
            lang === 'sw' ? "mf. 30" :
            "e.g. 30"
        );

        // Update dir button label with current language
        const dir = document.documentElement.getAttribute('dir') || 'ltr';
        dirBtn.textContent = dir === 'rtl' ? t.btn_ltr : t.btn_rtl;
    }

    // Live preview updater (desktop + mobile modal mirrors)
    function updateLivePreview() {
        const fields = {
            name: document.getElementById('name').value || '-',
            role: document.getElementById('role').value || '-',
            email: document.getElementById('email').value || '-',
            phone: document.getElementById('phone').value || '-',
            subscription_type: document.getElementById('subscription_type').value || '-',
            payment_status: document.getElementById('payment_status').value || '-'
        };
        // Desktop
        document.getElementById('preview-name').textContent = fields.name;
        document.getElementById('preview-role').textContent = fields.role;
        document.getElementById('preview-email').textContent = fields.email;
        document.getElementById('preview-phone').textContent = fields.phone;
        document.getElementById('preview-subscription_type').textContent = fields.subscription_type;
        document.getElementById('preview-payment_status').textContent = fields.payment_status;
        // Mobile modal mirrors
        document.getElementById('m-preview-name').textContent = fields.name;
        document.getElementById('m-preview-role').textContent = fields.role;
        document.getElementById('m-preview-email').textContent = fields.email;
        document.getElementById('m-preview-phone').textContent = fields.phone;
        document.getElementById('m-preview-subscription_type').textContent = fields.subscription_type;
        document.getElementById('m-preview-payment_status').textContent = fields.payment_status;
    }

    function attachLiveInputListeners() {
        document.querySelectorAll('.live-input').forEach(input => {
            input.addEventListener('input', updateLivePreview);
            input.addEventListener('change', updateLivePreview);
        });
    }

    // AJAX form submission with spinner + localized toast
    async function submitForm(event) {
        event.preventDefault();

        const form = event.target;
        const submitBtn = document.getElementById('submit-btn');
        const spinner = document.getElementById('submit-spinner');
        submitBtn.disabled = true;
        spinner.classList.remove('d-none');

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: form.method,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                },
                body: formData
            });

            if (!response.ok) throw new Error('Network response was not ok');

            // Expecting { success: true/false, ... }
            const result = await response.json();

            if (result.success) {
                showToast(langTexts[currentLang].toast_success);
            } else {
                showToast(langTexts[currentLang].toast_error, true);
            }
        } catch (error) {
            showToast(langTexts[currentLang].toast_error, true);
        } finally {
            submitBtn.disabled = false;
            spinner.classList.add('d-none');
        }
    }

    // Bootstrap toast helper
    function showToast(message, isError = false) {
        const toastEl = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');
        toastMessage.textContent = message;
        toastEl.classList.toggle('text-bg-success', !isError);
        toastEl.classList.toggle('text-bg-danger', isError);

        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    // Language select (fixed the original bug: wire to existing <select id="language-select">)
    function setupLanguageAndDirection() {
        const html = document.documentElement;

        // Apply translation initially
        translatePage(currentLang);
        updateLivePreview();

        // Language change -> translate + save + auto RTL for ar/he (if ever added)
        langSelect.addEventListener('change', () => {
            currentLang = langSelect.value;
            localStorage.setItem('lang', currentLang);
            translatePage(currentLang);
            updateLivePreview();

            // Auto RTL for Arabic/Hebrew if present in options (not currently)
            if (['ar', 'he'].includes(currentLang)) {
                setDirection('rtl');
            } else {
                // Keep user's explicit dir choice if they toggled; do not force LTR automatically
                // But update the dir button label to current language
                const t = langTexts[currentLang] || langTexts.en;
                const dir = html.getAttribute('dir') || 'ltr';
                dirBtn.textContent = dir === 'rtl' ? t.btn_ltr : t.btn_rtl;
            }
        });

        // Dir toggle persists in localStorage
        dirBtn.addEventListener('click', () => {
            const newDir = html.getAttribute('dir') === 'ltr' ? 'rtl' : 'ltr';
            setDirection(newDir);
        });

        function setDirection(dir) {
            const t = langTexts[currentLang] || langTexts.en;
            html.setAttribute('dir', dir);
            localStorage.setItem('dir', dir);
            dirBtn.textContent = dir === 'rtl' ? t.btn_ltr : t.btn_rtl;
        }
    }

    // Initialization
    function init() {
        attachLiveInputListeners();
        document.getElementById('settings-form').addEventListener('submit', submitForm);
        setupLanguageAndDirection();
        // Keep initial preview synced
        updateLivePreview();
    }

    document.addEventListener('DOMContentLoaded', init);
})();

@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toastEl = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');
        toastMessage.innerText = "{{ session('success') }}";
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    });
</script>
@endif

</script>

<style>
/* Keep preview card style even if earlier CSS loads later */
#live-preview {
    border: 1px solid #ccc;
    padding: 15px;
    border-radius: 5px;
    background-color: #f9f9f9;
}
</style>
</body>
</html>
