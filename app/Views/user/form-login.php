<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/css/stylelog.css">
</head>

<body>
    <div class="container">

        <!-- LADO LARANJA -->
        <aside class="lado-laranja">
            <div class="bemvindo">Bem-vindo de volta!</div>
            <p>Não tem uma conta? Cadastre-se agora!</p>
            <div class="botoes">
                <a href="?route=cadastro-form" class="btnLogar">Cadastrar</a>
            </div>
        </aside>

        <!-- LADO DIREITO -->
        <main class="lado-direito">
            <div class="cadastro">

                <div class="cadastro-topo">
                    <h1>Login</h1>
                    <img class="logo" src="app/css/img/logo.png" alt="Logo">
                </div>

                <form action="?route=login" method="post" id="formLogin">
                    <div class="grade">
                        <div class="campo-login">
                            <label for="email_user">E-mail</label>
                            <input type="email" id="email_user" name="email_user"
                                placeholder="Digite seu e-mail" autocomplete="email"
                                inputmode="email" autocapitalize="none" spellcheck="false" required>
                        </div>

                        <div class="campo-login">
                            <label for="senha_user">Senha</label>
                            <div class="campo-senha">
                                <input type="password" id="senha_user" name="senha_user"
                                    placeholder="Digite sua senha" autocomplete="current-password" required>
                                <button type="button" class="btnOlho" id="btnOlho"
                                    aria-label="Mostrar senha" aria-pressed="false">Mostrar</button>
                            </div>
                            <small class="aviso-caps" id="avisoCaps" hidden>⚠ Caps Lock está ligado</small>
                        </div>
                    </div>

                    <div class="botoes">
                        <a href="?route=home" class="btnWhite">Voltar</a>
                        <button type="submit" class="btnYellow" id="btnLogar">Logar</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        const form = document.getElementById("formLogin");
        const email = document.getElementById("email_user");
        const senha = document.getElementById("senha_user");
        const btnOlho = document.getElementById("btnOlho");
        const avisoCaps = document.getElementById("avisoCaps");
        const btnLogar = document.getElementById("btnLogar");

        // MÁSCARA DE E-MAIL: sem espaços e em minúsculas
        email.addEventListener("input", function () {
            this.value = this.value.replace(/\s/g, "");
        });
        email.addEventListener("blur", function () {
            this.value = this.value.trim().toLowerCase();
        });

        // MOSTRAR / OCULTAR SENHA
        btnOlho.addEventListener("click", function () {
            const mostrando = senha.type === "text";
            senha.type = mostrando ? "password" : "text";
            this.textContent = mostrando ? "Mostrar" : "Ocultar";
            this.setAttribute("aria-label", mostrando ? "Mostrar senha" : "Ocultar senha");
            this.setAttribute("aria-pressed", String(!mostrando));
            senha.focus();
        });

        // AVISO DE CAPS LOCK
        function checarCaps(e) {
            avisoCaps.hidden = !(e.getModifierState && e.getModifierState("CapsLock"));
        }
        senha.addEventListener("keydown", checarCaps);
        senha.addEventListener("keyup", checarCaps);
        senha.addEventListener("blur", function () { avisoCaps.hidden = true; });

        // EVITA CLIQUE DUPLO AO ENVIAR
        form.addEventListener("submit", function () {
            btnLogar.disabled = true;
            btnLogar.textContent = "Entrando...";
        });

        // Se o usuário voltar pelo navegador, reativa o botão
        window.addEventListener("pageshow", function () {
            btnLogar.disabled = false;
            btnLogar.textContent = "Logar";
        });
    </script>
</body>

</html>