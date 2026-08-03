<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - Liceo Nicolás Aguilar Murillo</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #F0F4F8;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #E1E8ED;
        }
        .header {
            background-color: #144C8A;
            padding: 30px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.02em;
        }
        .content {
            padding: 40px 30px;
            color: #2C4D73;
            line-height: 1.6;
        }
        .content p {
            margin: 0 0 20px 0;
            font-size: 16px;
        }
        .btn-container {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            background-color: #4A85DF;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            display: inline-block;
            transition: background-color 0.2s ease;
            box-shadow: 0 4px 10px rgba(74, 133, 223, 0.3);
        }
        .btn:hover {
            background-color: #3684F6;
        }
        .footer {
            background-color: #F8FAFC;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #4A6B92;
            border-top: 1px solid #E1E8ED;
        }
        .footer p {
            margin: 0 0 10px 0;
        }
        .footer p:last-child {
            margin: 0;
        }
        .link-alternative {
            word-break: break-all;
            font-size: 13px;
            color: #4A85DF;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Liceo Nicolás Aguilar Murillo</h1>
        </div>
        <div class="content">
            <p>Hola,</p>
            <p>Estás recibiendo este correo porque solicitaste restablecer la contraseña de tu cuenta de acceso en el <strong>Sistema de Control de Asistencia</strong>.</p>
            <p>Para proceder con el cambio, haz clic en el siguiente botón:</p>
            
            <div class="btn-container">
                <a href="{{ url('/password/reset/'.$token.'?email='.$email) }}" class="btn">Restablecer Contraseña</a>
            </div>
            
            <p>Este enlace de restablecimiento de contraseña expirará en <strong>60 minutos</strong>.</p>
            <p>Si no realizaste esta solicitud, puedes ignorar este mensaje de forma segura. Tu contraseña actual seguirá siendo la misma.</p>
            <p>Atentamente,<br>Soporte de Control de Asistencia</p>
        </div>
        <div class="footer">
            <p>Si tienes problemas para hacer clic en el botón "Restablecer Contraseña", copia y pega la siguiente URL en tu navegador web:</p>
            <p class="link-alternative">{{ url('/password/reset/'.$token.'?email='.$email) }}</p>
            <p style="margin-top: 20px; font-weight: 500;">© {{ date('Y') }} Liceo Nicolás Aguilar Murillo. Todos los derechos reservados.</p>
        </div>
    </div>
</body>
</html>
