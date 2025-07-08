import sys
import mysql.connector
from reportlab.lib.pagesizes import A4, landscape
from reportlab.lib import colors
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import mm
from reportlab.platypus import SimpleDocTemplate, Table, TableStyle, Paragraph, Spacer, Image, PageBreak
from reportlab.lib.enums import TA_CENTER, TA_LEFT, TA_RIGHT
from datetime import datetime, date, timedelta
import os
import traceback

class HojaDeRutaPDF:
    def __init__(self, db_config):
        """
        Inicializa la clase con la configuración de la base de datos
        db_config: diccionario con las claves: host, database, user, password
        """
        self.db_config = db_config
        self.styles = getSampleStyleSheet()
        self.setup_custom_styles()

        # Obtener versión y vigencia de la base de datos
        self.version, self.vigencia = self.get_version_vigencia()
    
    def get_version_vigencia(self, cotizacion=None):
        conn = None
        cursor = None
        try:
            conn = mysql.connector.connect(**self.db_config)
            cursor = conn.cursor(dictionary=True)
            
            if cotizacion:
                cursor.execute("SELECT version, vigencia FROM hoja_de_ruta WHERE cotizacion = %s LIMIT 1", (cotizacion,))
                encabezado = cursor.fetchone()
                
                if encabezado:
                    version = str(encabezado['version']).strip()
                    vigencia = str(encabezado['vigencia']).strip()
                    return version, vigencia
            
            return '1.0', '2024-01-01'
            
        except mysql.connector.Error as e:
            return '1.0', '2024-01-01'
        finally:
            if cursor:
                cursor.close()
            if conn and conn.is_connected():
                conn.close()
    
    def setup_custom_styles(self):
        """Configura estilos personalizados para el PDF"""
        self.header_style = ParagraphStyle(
            'HeaderStyle',
            parent=self.styles['Normal'],
            fontSize=8,
            fontName='Helvetica-Bold',
            alignment=TA_CENTER,
            spaceAfter=2,
            leading=14  # Espaciado entre líneas reducido (fontSize + 2)
        )
        
        self.subtitle_style = ParagraphStyle(
            'SubtitleStyle',
            parent=self.styles['Normal'],
            fontSize=8,
            fontName='Helvetica-Bold',
            alignment=TA_CENTER,
            spaceAfter=2,  # Reducido
            spaceBefore=2  # Reducido
        )
        
        self.code_style = ParagraphStyle(
            'CodeStyle',
            parent=self.styles['Normal'],
            fontSize=8,
            fontName='Helvetica',
            alignment=TA_RIGHT,
            spaceAfter=0,  # Sin espacio después
            leading=11     # Espaciado entre líneas muy reducido (fontSize + 2)
        )
        
        self.cotizacion_style = ParagraphStyle(
            'CotizacionStyle',
            parent=self.styles['Normal'],
            fontSize=8,
            fontName='Helvetica-Bold',
            alignment=TA_CENTER,
            spaceAfter=8
        )
        
        self.table_title_style = ParagraphStyle(
            'TableTitleStyle',
            parent=self.styles['Normal'],
            fontSize=8,
            fontName='Helvetica-Bold',
            alignment=TA_CENTER,
            spaceAfter=4
        )
        
        self.obs_style = ParagraphStyle(
            'ObsStyle',
            parent=self.styles['Normal'],
            fontSize=8,
            fontName='Helvetica',
            alignment=TA_LEFT,
            spaceAfter=3
        )
        
        # Estilo para los encabezados de tabla
        self.table_header_style = ParagraphStyle(
            'TableHeaderStyle',
            parent=self.styles['Normal'],
            fontSize=8,
            fontName='Helvetica-Bold',
            alignment=TA_CENTER,
            valign='MIDDLE'
        )
        
        # Estilo para el contenido de la tabla
        self.table_content_style = ParagraphStyle(
            'TableContentStyle',
            parent=self.styles['Normal'],
            fontSize=8,
            fontName='Helvetica',
            alignment=TA_CENTER,
            valign='MIDDLE'
        )

    def create_header(self, canvas, doc):
        """Crea el encabezado del PDF exactamente como en la imagen"""
        canvas.saveState()
        
        # Logo
        logo_cell = ""
        logo_path = os.path.join(os.path.dirname(__file__), '../img/sena.png') 
        if os.path.exists(logo_path):
            try:
                logo = Image(logo_path, width=50, height=50)
                logo_cell = logo
            except Exception as e:
                print(f"Error al cargar el logo: {e}")
        else:
            print(f"Advertencia: Logo no encontrado en {logo_path}")
        
        # Textos del encabezado principal con centrado perfecto
        header_center_style = ParagraphStyle(
            'HeaderCenterStyle',
            parent=self.styles['Normal'],
            fontSize=12,
            fontName='Helvetica-Bold',
            alignment=TA_CENTER,
            spaceAfter=2,
            leading=14,
            leftIndent=0,
            rightIndent=0
        )
        combined_title = Paragraph("CENTRO DE MATERIALES Y ENSAYOS<br/>REGIONAL DISTRITO CAPITAL", header_center_style)
        
        # Información del lado derecho combinada
        right_info_text = (
            "Código: F-065<br/>"
            f"Versión: {self.version}<br/>"
            f"Página {canvas.getPageNumber()} de 1<br/>"
            f"<font color='red'>Inicio de Vigencia: {self.vigencia}</font>"
        )
        
        right_info = Paragraph(right_info_text, self.code_style)

        # Tabla principal del encabezado
        header_table_data = [
            [logo_cell, combined_title, right_info]
        ]

        # Anchos calculados para centrado perfecto
        logo_width = 60*mm
        right_info_width = 70*mm
        center_width = doc.width - logo_width - right_info_width
        col_widths_header = [logo_width, center_width, right_info_width]

        # Tabla principal del encabezado
        header_table_data = [
            [logo_cell, combined_title, right_info]
        ]

        # Tabla principal del encabezado con centrado mejorado
        header_table_data = [
            [logo_cell, combined_title, right_info]
        ]

        # Anchos calculados para centrado perfecto
        logo_width = 60*mm
        right_info_width = 70*mm
        center_width = doc.width - logo_width - right_info_width
        col_widths_header = [logo_width, center_width, right_info_width]
        
        header_table = Table(header_table_data, colWidths=col_widths_header)
        
        header_table.setStyle(TableStyle([
            ('ALIGN', (0,0), (0,0), 'LEFT'),     # Logo a la izquierda
            ('ALIGN', (1,0), (1,0), 'CENTER'),   # Título al centro
            ('ALIGN', (2,0), (2,0), 'RIGHT'),    # Info a la derecha
            ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
            ('LEFTPADDING', (0,0), (-1,-1), 3),
            ('RIGHTPADDING', (0,0), (-1,-1), 3),
            ('TOPPADDING', (0,0), (-1,-1), 0),
            ('BOTTOMPADDING', (0,0), (-1,-1), 0),
        ]))
        
        header_height = header_table.wrapOn(canvas, doc.width, doc.topMargin)[1]
        header_table.drawOn(canvas, doc.leftMargin, doc.height + doc.topMargin - header_height + 15)
        
        # Título "HOJA DE RUTA ITEM DE ENSAYO" con el mismo centrado exacto
        canvas.setFont("Helvetica-Bold", 11)
        # Usar el mismo centro que la tabla del encabezado
        exact_center = doc.leftMargin + logo_width + (center_width / 2)
        canvas.drawCentredString(exact_center, 
                                doc.height + doc.topMargin - header_height - 8, 
                                "HOJA DE RUTA ITEM DE ENSAYO")

        canvas.restoreState()

    def create_footer(self, canvas, doc):
        """Crea el pie de página del PDF"""
        canvas.saveState()
        canvas.setFont("Helvetica-Oblique", 8)
        canvas.drawCentredString(doc.width/2 + doc.leftMargin, 20, 
                                 "Documento controlado, prohibida su reproducción parcial o total sin autorización")
        canvas.restoreState()

    def create_page_complete(self, canvas, doc):
        """Crea el encabezado y pie de página completos de cada página"""
        # Llamar al encabezado
        self.create_header(canvas, doc)
        # Llamar al pie de página
        self.create_footer(canvas, doc)

    def get_data_by_cotizacion(self, cotizacion):
        """Obtiene todos los datos de la base de datos que coincidan con la cotización"""
        conn = None
        cursor = None
        try:
            conn = mysql.connector.connect(**self.db_config)
            cursor = conn.cursor(dictionary=True)
            
            queries_to_try = [
            ("SELECT * FROM hoja_de_ruta WHERE cotizacion = %s ORDER BY id", (cotizacion.strip(),)),
            ("SELECT * FROM hoja_de_ruta WHERE cotizacion LIKE %s ORDER BY id", (f"%{cotizacion.strip()}%",)),
            ("SELECT * FROM hoja_de_ruta WHERE TRIM(cotizacion) = %s ORDER BY id", (cotizacion.strip(),))
        ]
            
            rows = []
            print(f"Buscando cotización: '{cotizacion}' en la base de datos...")
            for query, params in queries_to_try:
                try:
                    cursor.execute(query, params)
                    rows = cursor.fetchall()
                    if rows: 
                        print(f"Consulta exitosa con la query: '{query}'")
                        break
                except mysql.connector.Error as e_query:
                    print(f"Error al ejecutar la query '{query}': {e_query}")
            
            print(f"Registros encontrados para '{cotizacion}': {len(rows)}")
            
            if not rows:
                print("No se encontraron registros para la cotización especificada.")
                cursor.execute("SELECT DISTINCT cotizacion FROM hoja_de_ruta WHERE cotizacion IS NOT NULL AND cotizacion != ''")
                available = cursor.fetchall()
                print("Cotizaciones disponibles en la base de datos:")
                if available:
                    for cot in available:
                        print(f"   - '{cot['cotizacion']}'")
                else:
                    print("No se encontraron cotizaciones no nulas en la base de datos.")
            
            return rows
        except mysql.connector.Error as e:
            print(f"Error en la conexión o consulta a la base de datos: {e}")
            return None
        finally:
            if cursor:
                cursor.close()
            if conn and conn.is_connected():
                conn.close()

    def create_information_table(self, rows):
        """Crea la tabla de INFORMACIÓN ITEM DE ENSAYO exactamente como en la imagen"""
        
        # Encabezados exactos como en la imagen
        headers = [
            Paragraph('No. ítem', self.table_header_style),
            Paragraph('ID CLIENTE (Identificación del ítem de ensayo dado por el cliente)', self.table_header_style),
            Paragraph('Verificación realizada en F-011 Cotización', self.table_header_style),
            Paragraph('Fecha de Verificación', self.table_header_style),
            Paragraph('Descripción del ítem de ensayo', self.table_header_style),
            Paragraph('Ensayo a realizar', self.table_header_style),
            Paragraph('Método de ensayo', self.table_header_style),
            Paragraph('Cant. Ensayos', self.table_header_style),
            Paragraph('ID LAB (Código del ítem de ensayo asignado por el Laboratorio)', self.table_header_style),
            Paragraph('Fecha de recepción ítem de ensayo', self.table_header_style),
            Paragraph('Fecha pactada entrega de resultados por analista', self.table_header_style)
        ]
        
        table_data = [headers]
        
        print(f"Creando tabla de información con {len(rows)} registros...")
        
        for i, row in enumerate(rows, 1):
            # Formatear fechas
            fecha_verificacion = row.get('fecha_verificacion')
            if isinstance(fecha_verificacion, (datetime, date)): 
                fecha_verificacion = fecha_verificacion.strftime('%Y-%m-%d')
            else:
                fecha_verificacion = str(fecha_verificacion or '')

            fecha_recepcion = row.get('fecha_recepcion_item') 
            if isinstance(fecha_recepcion, (datetime, date)): 
                fecha_recepcion = fecha_recepcion.strftime('%Y-%m-%d')
            else:
                fecha_recepcion = str(fecha_recepcion or '')

            fecha_entrega_resultados = row.get('fecha_entrega_resultados')
            if isinstance(fecha_entrega_resultados, (datetime, date)): 
                fecha_entrega_resultados = fecha_entrega_resultados.strftime('%Y-%m-%d')
            else:
                fecha_entrega_resultados = str(fecha_entrega_resultados or '')

            table_data.append([
                Paragraph(str(row.get('no_item', '') or i), self.table_content_style), 
                Paragraph(str(row.get('id_cliente', '')), self.table_content_style),
                Paragraph(str(row.get('verificacion_f011_cotizacion', '')), self.table_content_style),
                Paragraph(fecha_verificacion, self.table_content_style),
                Paragraph(str(row.get('descripcion_item_ensayo', '')), self.table_content_style), 
                Paragraph(str(row.get('ensayo_a_realizar', '')), self.table_content_style),
                Paragraph(str(row.get('metodo_de_ensayo', '')), self.table_content_style), 
                Paragraph(str(row.get('cantidad_ensayos', '')), self.table_content_style),
                Paragraph(str(row.get('id_lab', '')), self.table_content_style),
                Paragraph(fecha_recepcion, self.table_content_style),
                Paragraph(fecha_entrega_resultados, self.table_content_style)
            ])
        
        # Anchos de columna ajustados para ocupar todo el ancho de la página (277mm total)
        col_widths = [
            17*mm,  # No. Item
            22*mm,  # ID CLIENTE
            25*mm,  # Verificación
            20*mm,  # Fecha Verificación
            35*mm,  # Descripción
            35*mm,  # Ensayo a realizar
            25*mm,  # Método
            14*mm,  # Cant. Ensayos
            28*mm,  # ID LAB
            26*mm,  # Fecha recepción
            30*mm   # Fecha entrega
        ]
        
        table = Table(table_data, colWidths=col_widths)
        
        table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, 0), colors.lightgrey),
            ('TEXTCOLOR', (0, 0), (-1, 0), colors.black),
            ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
            ('FONTNAME', (0, 0), (-1, 0), 'Helvetica-Bold'),
            ('FONTSIZE', (0, 0), (-1, -1), 7),
            ('GRID', (0, 0), (-1, -1), 1, colors.black),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('LEFTPADDING', (0,0), (-1,-1), 2),
            ('RIGHTPADDING', (0,0), (-1,-1), 2),
            ('TOPPADDING', (0,0), (-1,-1), 3),
            ('BOTTOMPADDING', (0,0), (-1,-1), 3),
        ]))
        
        return table

    def create_execution_table(self, rows):
        """Crea la segunda tabla exactamente como en la imagen"""
        
        headers = [
            Paragraph('No. ítem', self.table_header_style),
            Paragraph('Laboratorio al que ingresa ítem(s)', self.table_header_style),
            Paragraph('Fecha de entrega de ítem(s) al analista', self.table_header_style),
            Paragraph('Hora de entrega de ítem(s)', self.table_header_style),
            Paragraph('Nombre del Analista quien recibe ítem(s) para ensayo', self.table_header_style),
            Paragraph('Firma del analista quien recibe ítem(s)', self.table_header_style),
            Paragraph('Fecha ejecución ensayo del ensayo', self.table_header_style),
            Paragraph('Fecha de entrega ítem(s) ensayados', self.table_header_style),
            Paragraph('Firma quien recibe ítem(s) ensayados', self.table_header_style)
        ]
        
        table_data = [headers]
        
        print(f"Creando tabla de ejecución con {len(rows)} registros...")
        
        for i, row in enumerate(rows, 1):  
            # Formatear fechas y horas
            fecha_entrega_items_analista = row.get('fecha_entrega_items_analista')
            if isinstance(fecha_entrega_items_analista, (datetime, date)):
                fecha_entrega_items_analista = fecha_entrega_items_analista.strftime('%Y-%m-%d')
            else:
                fecha_entrega_items_analista = str(fecha_entrega_items_analista or '')
            
            hora_entrega_items = row.get('hora_entrega_items')
            if isinstance(hora_entrega_items, timedelta):
                total_seconds = int(hora_entrega_items.total_seconds())
                hours, remainder = divmod(total_seconds, 3600)
                minutes, seconds = divmod(remainder, 60)
                hora_entrega_items = f"{hours:02}:{minutes:02}"
            else:
                hora_entrega_items = str(hora_entrega_items or '')

            fecha_ejecucion_ensayo = row.get('fecha_ejecucion_ensayo')
            if isinstance(fecha_ejecucion_ensayo, (datetime, date)):
                fecha_ejecucion_ensayo = fecha_ejecucion_ensayo.strftime('%Y-%m-%d')
            else:
                fecha_ejecucion_ensayo = str(fecha_ejecucion_ensayo or '')

            fecha_entrega_items_ensayo = row.get('fecha_entrega_items_ensayo')
            if isinstance(fecha_entrega_items_ensayo, (datetime, date)):
                fecha_entrega_items_ensayo = fecha_entrega_items_ensayo.strftime('%Y-%m-%d')
            else:
                fecha_entrega_items_ensayo = str(fecha_entrega_items_ensayo or '')

            table_data.append([
                Paragraph(str(row.get('no_item_2', '') or row.get('no_item', '') or i), self.table_content_style),
                Paragraph(str(row.get('laboratorio_ingresa_items', '') or str(i)), self.table_content_style),
                Paragraph(fecha_entrega_items_analista, self.table_content_style),
                Paragraph(hora_entrega_items, self.table_content_style),
                Paragraph(str(row.get('nombre_analista_recibe_items', '')), self.table_content_style),
                Paragraph('', self.table_content_style),  # Firma vacía como en la imagen
                Paragraph(fecha_ejecucion_ensayo, self.table_content_style),
                Paragraph(fecha_entrega_items_ensayo, self.table_content_style),
                Paragraph('', self.table_content_style)   # Firma vacía como en la imagen
            ])
        
        # Anchos de columna para ocupar todo el ancho de la página (277mm total)
        col_widths = [
            17*mm,  # No. Item
            33*mm,  # Laboratorio
            28*mm,  # Fecha entrega
            22*mm,  # Hora
            42*mm,  # Nombre analista
            28*mm,  # Firma analista
            35*mm,  # Fecha ejecución
            36*mm,  # Fecha entrega items
            36*mm   # Firma quien recibe
        ]

        table = Table(table_data, colWidths=col_widths)
        
        table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, 0), colors.lightgrey),
            ('TEXTCOLOR', (0, 0), (-1, 0), colors.black),
            ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
            ('FONTNAME', (0, 0), (-1, 0), 'Helvetica-Bold'),
            ('FONTSIZE', (0, 0), (-1, -1), 7),
            ('GRID', (0, 0), (-1, -1), 1, colors.black),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('LEFTPADDING', (0,0), (-1,-1), 2),
            ('RIGHTPADDING', (0,0), (-1,-1), 2),
            ('TOPPADDING', (0,0), (-1,-1), 3),
            ('BOTTOMPADDING', (0,0), (-1,-1), 3),
        ]))
        
        return table

    def generate_pdf(self, cotizacion, output_filename=None):
        """Genera el PDF principal basado en el número de cotización"""
        if output_filename is None:
            output_filename = f'hoja_de_ruta_cotizacion_{cotizacion}.pdf'
        
        rows = self.get_data_by_cotizacion(cotizacion)
        if not rows:
            print(f"No se encontraron registros para la cotización: {cotizacion}. No se generará el PDF.")
            return False
        
        print(f"Se encontraron {len(rows)} registros para la cotización {cotizacion}. Procediendo a generar PDF...")
        
        # Obtener version y vigencia desde registro de encabezado
        print("=== OBTENIENDO VERSIÓN Y VIGENCIA DESDE ENCABEZADO ===")
        try:
            temp_conn = mysql.connector.connect(**self.db_config)
            temp_cursor = temp_conn.cursor(dictionary=True)
            temp_cursor.execute("SELECT version, vigencia FROM hoja_de_ruta WHERE tipo = 'encabezado' ORDER BY id DESC LIMIT 1")
            temp_result = temp_cursor.fetchone()
            
            if temp_result:
                self.version = str(temp_result['version']).strip()
                self.vigencia = str(temp_result['vigencia']).strip()
                print(f"Version obtenida del encabezado: '{self.version}'")
                print(f"Vigencia obtenida del encabezado: '{self.vigencia}'")
            else:
                self.version = '1.0'
                self.vigencia = '2024-01-01'
                print("No se encontró registro de encabezado")
                
            temp_cursor.close()
            temp_conn.close()
            
        except Exception as e:
            print(f"Error obteniendo encabezado: {e}")
            self.version = '1.0'
            self.vigencia = '2024-01-01'
        
        print("===========================================")

        # Configuración del documento
        doc = SimpleDocTemplate(
            output_filename,
            pagesize=landscape(A4),
            rightMargin=10*mm,
            leftMargin=10*mm,
            topMargin=55*mm,  # Reducido para subir el contenido
            bottomMargin=25*mm
        )
        
        story = []
        
        # Número de cotización con formato específico - alineado a la izquierda
        cotizacion_table_data = [
            [Paragraph("No. Cotización", self.table_header_style), 
             Paragraph(str(cotizacion), self.table_header_style)]
        ]
        
        # Usar un ancho más pequeño para la celda de CME
        cotizacion_table = Table(cotizacion_table_data, colWidths=[60*mm, 70*mm])  # Reducido de 100mm a 70mm
        cotizacion_table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, -1), colors.lightgrey),
            ('GRID', (0, 0), (-1, -1), 1, colors.black),
            ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
            ('FONTNAME', (0, 0), (-1, -1), 'Helvetica-Bold'),
            ('FONTSIZE', (0, 0), (-1, -1), 9),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('LEFTPADDING', (0,0), (-1,-1), 3),
            ('RIGHTPADDING', (0,0), (-1,-1), 3),
            ('TOPPADDING', (0,0), (-1,-1), 3),
            ('BOTTOMPADDING', (0,0), (-1,-1), 3),
        ]))
        
        # Crear un contenedor para alinear la tabla a la izquierda
        cotizacion_container = Table([[cotizacion_table]], colWidths=[doc.width])
        cotizacion_container.setStyle(TableStyle([
            ('ALIGN', (0, 0), (0, 0), 'LEFT'),
            ('VALIGN', (0, 0), (0, 0), 'TOP'),
            ('LEFTPADDING', (0, 0), (0, 0), 0),
            ('RIGHTPADDING', (0, 0), (0, 0), 0),
            ('TOPPADDING', (0, 0), (0, 0), 0),
            ('BOTTOMPADDING', (0, 0), (0, 0), 0),
        ]))
        
        story.append(cotizacion_container)
        story.append(Spacer(1, 8))  # Con espacio después de la tabla cotización
        
        # Título de la primera tabla dentro de una celda
        title_table_data = [
            [Paragraph("INFORMACIÓN ITEM DE ENSAYO", self.table_title_style)]
        ]
        
        title_table = Table(title_table_data, colWidths=[277*mm])  # Ancho completo de la página
        title_table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, -1), colors.lightgrey),
            ('GRID', (0, 0), (-1, -1), 1, colors.black),
            ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
            ('FONTNAME', (0, 0), (-1, -1), 'Helvetica-Bold'),
            ('FONTSIZE', (0, 0), (-1, -1), 10),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('LEFTPADDING', (0,0), (-1,-1), 3),
            ('RIGHTPADDING', (0,0), (-1,-1), 3),
            ('TOPPADDING', (0,0), (-1,-1), 4),
            ('BOTTOMPADDING', (0,0), (-1,-1), 4),
        ]))
        
        story.append(title_table)
        story.append(Spacer(1, 0))  # Sin espacio entre el título y la tabla
        
        # Primera tabla - ahora ocupa todo el ancho
        info_table = self.create_information_table(rows)
        story.append(info_table)
        story.append(Spacer(1, 0))  # Sin espacio entre las tablas
        
        # Segunda tabla - ahora ocupa todo el ancho
        execution_table = self.create_execution_table(rows)
        story.append(execution_table)
        story.append(Spacer(1, 12))
        
        # Buscar una observación de cada tipo de la base de datos
        observacion_laboratorio = ""
        observacion_cliente = ""
        
        for row in rows:
            if row.get('observaciones_laboratorio') and not observacion_laboratorio:
                observacion_laboratorio = row.get('observaciones_laboratorio', '')
            
            if row.get('observaciones_cliente') and not observacion_cliente:
                observacion_cliente = row.get('observaciones_cliente', '')
        
        # Tabla de Observaciones del Laboratorio
        lab_title_data = [
            [Paragraph("OBSERVACIONES LABORATORIO", self.table_title_style)]
        ]
        
        lab_title_table = Table(lab_title_data, colWidths=[277*mm])
        lab_title_table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, -1), colors.lightgrey),
            ('GRID', (0, 0), (-1, -1), 1, colors.black),
            ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
            ('FONTNAME', (0, 0), (-1, -1), 'Helvetica-Bold'),
            ('FONTSIZE', (0, 0), (-1, -1), 10),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('LEFTPADDING', (0,0), (-1,-1), 3),
            ('RIGHTPADDING', (0,0), (-1,-1), 3),
            ('TOPPADDING', (0,0), (-1,-1), 4),
            ('BOTTOMPADDING', (0,0), (-1,-1), 4),
        ]))
        
        story.append(lab_title_table)
        
        # Contenido Observación Laboratorio - sin espacer
        lab_obs_data = [
            [Paragraph(observacion_laboratorio, self.obs_style)]
        ]
        
        lab_obs_table = Table(lab_obs_data, colWidths=[277*mm])
        lab_obs_table.setStyle(TableStyle([
            ('GRID', (0, 0), (-1, -1), 1, colors.black),
            ('ALIGN', (0, 0), (-1, -1), 'LEFT'),
            ('FONTNAME', (0, 0), (-1, -1), 'Helvetica'),
            ('FONTSIZE', (0, 0), (-1, -1), 9),
            ('VALIGN', (0, 0), (-1, -1), 'TOP'),
            ('LEFTPADDING', (0,0), (-1,-1), 5),
            ('RIGHTPADDING', (0,0), (-1,-1), 5),
            ('TOPPADDING', (0,0), (-1,-1), 8),
            ('BOTTOMPADDING', (0,0), (-1,-1), 8),
        ]))
        
        story.append(lab_obs_table)
        story.append(Spacer(1, 0))  # Sin espacio entre observaciones
        
        # Tabla de Observaciones del Cliente
        client_title_data = [
            [Paragraph("OBSERVACIONES DEL CLIENTE", self.table_title_style)]
        ]
        
        client_title_table = Table(client_title_data, colWidths=[277*mm])
        client_title_table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, -1), colors.lightgrey),
            ('GRID', (0, 0), (-1, -1), 1, colors.black),
            ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
            ('FONTNAME', (0, 0), (-1, -1), 'Helvetica-Bold'),
            ('FONTSIZE', (0, 0), (-1, -1), 10),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('LEFTPADDING', (0,0), (-1,-1), 3),
            ('RIGHTPADDING', (0,0), (-1,-1), 3),
            ('TOPPADDING', (0,0), (-1,-1), 4),
            ('BOTTOMPADDING', (0,0), (-1,-1), 4),
        ]))
        
        story.append(client_title_table)
        
        # Contenido Observación Cliente - sin espacer
        client_obs_data = [
            [Paragraph(observacion_cliente, self.obs_style)]
        ]
        
        client_obs_table = Table(client_obs_data, colWidths=[277*mm])
        client_obs_table.setStyle(TableStyle([
            ('GRID', (0, 0), (-1, -1), 1, colors.black),
            ('ALIGN', (0, 0), (-1, -1), 'LEFT'),
            ('FONTNAME', (0, 0), (-1, -1), 'Helvetica'),
            ('FONTSIZE', (0, 0), (-1, -1), 9),
            ('VALIGN', (0, 0), (-1, -1), 'TOP'),
            ('LEFTPADDING', (0,0), (-1,-1), 5),
            ('RIGHTPADDING', (0,0), (-1,-1), 5),
            ('TOPPADDING', (0,0), (-1,-1), 8),
            ('BOTTOMPADDING', (0,0), (-1,-1), 8),
        ]))
        
        story.append(client_obs_table)
        
        try:
            doc.build(story, onFirstPage=self.create_page_complete, onLaterPages=self.create_page_complete)
            print(f"PDF generado exitosamente: {output_filename}")
            return True
        except Exception as e:
            print(f"Error al construir el PDF: {e}")
            traceback.print_exc()
            return False

    def list_available_cotizaciones(self):
        """Lista las cotizaciones disponibles en la base de datos"""
        conn = None
        cursor = None
        try:
            conn = mysql.connector.connect(**self.db_config)
            cursor = conn.cursor(dictionary=True)
            
            cursor.execute("DESCRIBE hoja_de_ruta")
            columns = cursor.fetchall()
            
            print("Estructura de la tabla 'hoja_de_ruta':")
            print("-" * 60)
            for col in columns:
                print(f"Columna: {col['Field']} | Tipo: {col['Type']}")
            print("-" * 60)
            
            cursor.execute("""
                SELECT cotizacion, COUNT(*) as total_registros 
                FROM hoja_de_ruta 
                WHERE cotizacion IS NOT NULL AND cotizacion != '' 
                GROUP BY cotizacion 
                ORDER BY cotizacion
            """)
            cotizaciones = cursor.fetchall()
            
            if cotizaciones:
                print(f"\nCotizaciones disponibles ({len(cotizaciones)} diferentes):")
                print("-" * 60)
                for cot in cotizaciones:
                    print(f"Cotización: {cot['cotizacion']} - Registros: {cot['total_registros']}")
                print("-" * 60)
                
                cursor.execute("SELECT * FROM hoja_de_ruta ORDER BY cotizacion, id LIMIT 3")
                sample_rows = cursor.fetchall()
                
                print(f"\nEjemplos de registros (primeros 3):")
                print("-" * 60)
                for i, row in enumerate(sample_rows, 1):
                    print(f"\nRegistro {i}:")
                    for key, value in row.items():
                        if value is not None:
                            print(f"   {key}: {value}")
                print("-" * 60)
            else:
                print("No se encontraron cotizaciones en la tabla hoja_de_ruta")
                
            return cotizaciones
        except mysql.connector.Error as e:
            print(f"Error al consultar la base de datos para listar cotizaciones: {e}")
            return None
        finally:
            if cursor:
                cursor.close()
            if conn and conn.is_connected():
                conn.close()

# --- Bloque principal del script (main function) ---
if __name__ == "__main__":
    try:
        # Configuración de la base de datos
        db_config = {
            'host': 'localhost',
            'database': 'sena',
            'user': 'root',
            'password': '',
            'port': 3306,
            'charset': 'utf8mb4'
        }

        # --- PRUEBA DE CONEXIÓN A LA BASE DE DATOS ---
        print("--- Iniciando prueba de conexión a la base de datos ---")
        try:
            test_conn = mysql.connector.connect(**db_config)
            if test_conn.is_connected():
                print("¡Conexión a la base de datos exitosa!")
                test_conn.close()
            else:
                print("Error: No se pudo conectar a la base de datos (is_connected retornó False).")
                sys.exit(1) 
        except mysql.connector.Error as err:
            print(f"Error de conexión a la base de datos: {err}")
            print("Asegúrate de que MySQL esté funcionando y que las credenciales sean correctas.")
            sys.exit(1) 
        print("--- Prueba de conexión finalizada ---")

        # Verificar argumentos para la generación del PDF
        if len(sys.argv) < 3:
            print("Error: Argumentos insuficientes")
            print("Uso: python pdf_hoja_ruta.py <COTIZACION> <RUTA_SALIDA>")
            
            # Si no hay argumentos, listar cotizaciones disponibles
            print("\nListando cotizaciones disponibles en la base de datos:")
            temp_generator = HojaDeRutaPDF(db_config)
            temp_generator.list_available_cotizaciones()
            sys.exit(1)
        
        cotizacion = sys.argv[1] 
        output_path = sys.argv[2]
        
        print(f"\nIniciando generación de PDF para cotización: {cotizacion}")
        print(f"Archivo de salida: {output_path}")
        print(f"Directorio de trabajo actual: {os.getcwd()}")
        
        # Crear generador
        print("Creando instancia de HojaDeRutaPDF...")
        generator = HojaDeRutaPDF(db_config)
        
        # Generar PDF
        print("Llamando a generate_pdf...")
        success = generator.generate_pdf(cotizacion, output_path)
        
        if success and os.path.exists(output_path):
            file_size = os.path.getsize(output_path)
            print(f"Verificación: PDF generado exitosamente en {output_path}")
            print(f"Tamaño del archivo: {file_size} bytes")
            
            if file_size == 0:
                print("Advertencia: El archivo PDF generado está vacío.")
                sys.exit(1)
            
            sys.exit(0)
        else:
            print("Error: La generación del PDF falló o el archivo no fue creado.")
            sys.exit(1)
            
    except Exception as e:
        print(f"\n--- ERROR INESPERADO EN EL SCRIPT PRINCIPAL ---")
        print(f"Tipo de error: {type(e).__name__}")
        print(f"Mensaje: {e}")
        print("\nTraceback completo:")
        traceback.print_exc()
        sys.exit(1)