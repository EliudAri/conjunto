<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido al Sistema</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 10px; border: 1px solid #dee2e6;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #4f46e5; margin: 0;">¡Bienvenido al Sistema!</h1>
            <p style="color: #6b7280; margin: 10px 0 0 0;">Tu cuenta ha sido creada exitosamente</p>
        </div>

        <p style="margin-bottom: 20px;">Hola <strong>{{ $userName }}</strong>,</p>

        <p style="margin-bottom: 20px;">
            Te informamos que tu cuenta ha sido creada en el sistema de gestión de propiedades. 
            A continuación encontrarás tus credenciales de acceso:
        </p>

        <div style="background-color: #e0e7ff; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #4f46e5;">
            <p style="margin: 0 0 10px 0; font-weight: bold; color: #4f46e5;">Tu contraseña temporal:</p>
            <p style="margin: 0; font-size: 24px; font-weight: bold; color: #1f2937; letter-spacing: 2px;">{{ $password }}</p>
        </div>

        <p style="margin-bottom: 20px;">
            <strong>Importante:</strong> Por seguridad, te recomendamos cambiar tu contraseña la primera vez que inicies sesión.
        </p>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/login') }}" style="background-color: #4f46e5; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;">
                Iniciar Sesión
            </a>
        </div>

        <p style="font-size: 12px; color: #9ca3af; text-align: center; margin-top: 30px;">
            Si no solicitaste esta cuenta, por favor ignora este correo.
        </p>
    </div>
</body>
</html>
