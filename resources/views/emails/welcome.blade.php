<!DOCTYPE html>
<html lang="pt-BR">
<body style="margin:0; padding:0; background:#121212; font-family:Arial, sans-serif;">
  <div style="max-width:520px; margin:30px auto; background:#181818; border-radius:12px; padding:32px; color:#ffffff;">
    <h1 style="color:#1DB954; margin-top:0;">FIECFY</h1>
    <h2>Olá, {{ $user->name }}! 🎧</h2>
    <p style="color:#b3b3b3; line-height:1.6;">
      Seu cadastro foi concluído com sucesso. Agora você já pode
      explorar artistas, álbuns e músicas no FIECFY.
    </p>
    <a href="{{ config('app.frontend_url') }}"
       style="display:inline-block; background:#1DB954; color:#000; padding:12px 24px; border-radius:24px; text-decoration:none; font-weight:bold;">
      Começar a ouvir
    </a>
  </div>
</body>
</html>