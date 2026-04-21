<?php include('index_header.php'); ?>
    <body class="auth-page">
        <main class="auth-shell">
            <section class="auth-story">
                <div class="auth-brand">
                    <span class="brand-mark">IL</span>
                    <span class="auth-brand-copy">
                        <strong>InsideLink</strong>
                        <span>Modern Internal Social Hub</span>
                    </span>
                </div>
                <div class="auth-copy">
                    <span class="eyebrow">Internal Communication Workspace</span>
                    <h1 class="hero-title">Bring updates, people, and private conversations into one local network.</h1>
                    <p>InsideLink gives teams one internal place to sign in, publish updates, manage profiles, discover coworkers, exchange direct messages, and keep lightweight image galleries without leaving the local environment.</p>
                    <div class="auth-badges">
                        <span class="auth-badge"><?php echo app_icon('shield'); ?> Account access</span>
                        <span class="auth-badge"><?php echo app_icon('comments'); ?> Direct messages</span>
                        <span class="auth-badge"><?php echo app_icon('picture'); ?> Media uploads</span>
                        <span class="auth-badge"><?php echo app_icon('sitemap'); ?> Workplace network</span>
                    </div>
                    <div class="auth-highlights">
                        <article class="auth-highlight">
                            <span>Core Flow</span>
                            <strong>Profiles</strong>
                            <p>Clear identity, richer personal details, and editable account information.</p>
                        </article>
                        <article class="auth-highlight">
                            <span>Core Flow</span>
                            <strong>Publishing</strong>
                            <p>Post updates to a shared feed with cleaner cards and better reading rhythm.</p>
                        </article>
                        <article class="auth-highlight">
                            <span>Core Flow</span>
                            <strong>Messaging</strong>
                            <p>Reach teammates directly once they are part of your internal network.</p>
                        </article>
                    </div>
                </div>
            </section>
            <section class="auth-panel">
                <div id="container_demo">
                    <a class="hiddenanchor" id="toregister"></a>
                    <a class="hiddenanchor" id="tologin"></a>
                    <div id="wrapper">
                        <div id="login" class="animate form">
								<?php include('login_form.php'); ?>
                        </div>
                        <div id="register" class="animate form">
								<?php include('sign_up_form.php'); ?>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
