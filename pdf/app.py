from flask import Flask, send_file, request, jsonify
import os
from pdf_hoja_ruta import HojaDeRutaPDF

app = Flask(__name__)

# Configuración de la base de datos
DB_CONFIG = {
    'host': 'localhost',
    'database': 'sena',
    'user': 'root',
    'password': '',
    'port': 3306,
    'charset': 'utf8mb4'
}

@app.route("/pdf")  # Cambiado para coincidir con tu enlace
def generar_pdf():
    """Genera y descarga PDF de hoja de ruta"""
    try:
        # Obtener ID de la cotización
        record_cotizacion = request.args.get("cotizacion")
        if not record_cotizacion or not record_cotizacion.isdigit():
            return "Cotización inválido", 400

        # Crear instancia del generador
        generator = HojaDeRutaPDF(DB_CONFIG)

        # Generar nombre del archivo
        filename = f"hoja_de_ruta_{record_cotizacion}.pdf"
        
        # Generar PDF
        success = generator.generate_pdf(int(record_cotizacion), filename)

        if success and os.path.exists(filename):
            # Enviar archivo y eliminarlo después
            return send_file(
                filename, 
                as_attachment=True,
                download_name=filename,
                mimetype='application/pdf'
            )
        else:
            return "Error al generar el PDF", 500

    except Exception as e:
        print(f"Error: {e}")
        return f"Error interno del servidor: {str(e)}", 500

@app.route("/test")
def test():
    """Ruta de prueba para verificar que el servidor funciona"""
    return "Servidor Flask funcionando correctamente"

@app.route("/")
def home():
    """Página de inicio"""
    return """
    <h1>Generador de PDF - Hoja de Ruta</h1>
    <p>Servidor funcionando correctamente</p>
    <p>Usa: <code>/pdf?cotizacion=NUMERO</code> para generar PDF</p>
    <p>Prueba: <a href="/test">Test del servidor</a></p>
    """

if __name__ == "__main__":
    print("Iniciando servidor Flask...")
    print("Servidor disponible en: http://localhost:5000")
    print("Para generar PDF usa: http://localhost:5000/pdf?id=NUMERO")
    app.run(debug=True, port=5000, host='0.0.0.0')