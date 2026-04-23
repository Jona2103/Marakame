-- ============================================================================
-- MK-Clinical — Seed Catálogo de Suministros
-- Script SQL para ejecutar en DBeaver
-- Fecha: 2026-04-21
-- ============================================================================
-- Precios de referencia en MXN aproximados (actualizar según proveedor)
-- ============================================================================

INSERT INTO `suministros`
  (`clave`, `nombre`, `descripcion`, `categoria`, `unidad`, `precio_referencia`, `activo`, `created_at`, `updated_at`)
VALUES

-- ============================================================================
-- LIMPIEZA
-- ============================================================================
('LIM-001', 'Jabón antibacterial líquido 1L',     'Para lavado de manos, aroma neutro',                 'Limpieza', 'Pieza',    52.00, 1, NOW(), NOW()),
('LIM-002', 'Cloro desinfectante 1L',              'Hipoclorito de sodio al 6%',                         'Limpieza', 'Pieza',    28.00, 1, NOW(), NOW()),
('LIM-003', 'Cloro desinfectante 3.8L (galón)',    'Hipoclorito de sodio al 6%',                         'Limpieza', 'Pieza',    85.00, 1, NOW(), NOW()),
('LIM-004', 'Detergente en polvo 1kg',             'Para lavado de ropa',                                'Limpieza', 'Kilo',     45.00, 1, NOW(), NOW()),
('LIM-005', 'Suavizante de telas 1L',              '',                                                   'Limpieza', 'Pieza',    38.00, 1, NOW(), NOW()),
('LIM-006', 'Limpiador multiusos concentrado 1L',  'Desinfectante de superficies',                       'Limpieza', 'Pieza',    55.00, 1, NOW(), NOW()),
('LIM-007', 'Desengrasante 500ml',                 'Para cocina y áreas de alimentos',                   'Limpieza', 'Pieza',    42.00, 1, NOW(), NOW()),
('LIM-008', 'Jabón para trastes 1L',               '',                                                   'Limpieza', 'Pieza',    32.00, 1, NOW(), NOW()),
('LIM-009', 'Gel antibacterial 500ml',             'Alcohol al 70%, sin enjuague',                       'Limpieza', 'Pieza',    65.00, 1, NOW(), NOW()),
('LIM-010', 'Gel antibacterial 1L',                'Alcohol al 70%, sin enjuague',                       'Limpieza', 'Pieza',    95.00, 1, NOW(), NOW()),
('LIM-011', 'Desodorante ambiental en aerosol',    '400ml, aroma lavanda o pino',                        'Limpieza', 'Pieza',    58.00, 1, NOW(), NOW()),
('LIM-012', 'Papel higiénico doble hoja (paq 4)',  'Rollo jumbo o doméstico',                            'Limpieza', 'Paquete',  48.00, 1, NOW(), NOW()),
('LIM-013', 'Toallas de papel (paq 6 rollos)',     'Para secado de manos',                               'Limpieza', 'Paquete',  75.00, 1, NOW(), NOW()),
('LIM-014', 'Bolsas de basura 60L (caja 100)',     'Negras, calibre grueso',                             'Limpieza', 'Caja',     85.00, 1, NOW(), NOW()),
('LIM-015', 'Bolsas de basura 120L (caja 50)',     'Negras, calibre extra grueso',                       'Limpieza', 'Caja',     95.00, 1, NOW(), NOW()),
('LIM-016', 'Escoba doméstica',                    'Con mango plástico y cerdas de nylon',               'Limpieza', 'Pieza',   120.00, 1, NOW(), NOW()),
('LIM-017', 'Trapeador de microfibra',             'Con escurridor incluido',                            'Limpieza', 'Pieza',   180.00, 1, NOW(), NOW()),
('LIM-018', 'Cubeta 10L con tapa',                 '',                                                   'Limpieza', 'Pieza',    65.00, 1, NOW(), NOW()),
('LIM-019', 'Guantes de hule multiusos (par)',     'Talla M, para limpieza general',                     'Limpieza', 'Par',      28.00, 1, NOW(), NOW()),
('LIM-020', 'Franela de limpieza (paq 3)',         'Microfibra, multiusos',                              'Limpieza', 'Paquete',  45.00, 1, NOW(), NOW()),
('LIM-021', 'Estropajo de fibra (paq 3)',          '',                                                   'Limpieza', 'Paquete',  22.00, 1, NOW(), NOW()),
('LIM-022', 'Fibra verde con esponja (paq 3)',     '',                                                   'Limpieza', 'Paquete',  28.00, 1, NOW(), NOW()),
('LIM-023', 'Atomizador / spray vacío 500ml',      'Para preparar soluciones de limpieza',               'Limpieza', 'Pieza',    35.00, 1, NOW(), NOW()),

-- ============================================================================
-- PAPELERÍA
-- ============================================================================
('PAP-001', 'Resma papel bond carta 75g',          '500 hojas, blanco',                                  'Papelería', 'Resma',   115.00, 1, NOW(), NOW()),
('PAP-002', 'Resma papel bond oficio 75g',         '500 hojas, blanco',                                  'Papelería', 'Resma',   130.00, 1, NOW(), NOW()),
('PAP-003', 'Folder manila carta (paq 25)',         '',                                                   'Papelería', 'Paquete',  45.00, 1, NOW(), NOW()),
('PAP-004', 'Folder manila oficio (paq 25)',        '',                                                   'Papelería', 'Paquete',  55.00, 1, NOW(), NOW()),
('PAP-005', 'Pluma bolígrafo azul (caja 12)',       'Punta media',                                        'Papelería', 'Caja',     58.00, 1, NOW(), NOW()),
('PAP-006', 'Pluma bolígrafo negro (caja 12)',      'Punta media',                                        'Papelería', 'Caja',     58.00, 1, NOW(), NOW()),
('PAP-007', 'Lápiz #2 (caja 12)',                   '',                                                   'Papelería', 'Caja',     35.00, 1, NOW(), NOW()),
('PAP-008', 'Corrector líquido',                    'Blanco opaco, punta de brocha',                      'Papelería', 'Pieza',    18.00, 1, NOW(), NOW()),
('PAP-009', 'Grapas estándar 26/6 (caja)',          '5,000 piezas',                                       'Papelería', 'Caja',     28.00, 1, NOW(), NOW()),
('PAP-010', 'Clips estándar (caja 100)',             'Metálico cromado #1',                                'Papelería', 'Caja',     18.00, 1, NOW(), NOW()),
('PAP-011', 'Ligas #18 (bolsa 100g)',               '',                                                   'Papelería', 'Bolsa',    22.00, 1, NOW(), NOW()),
('PAP-012', 'Cinta adhesiva transparente 18mm',     '',                                                   'Papelería', 'Pieza',    18.00, 1, NOW(), NOW()),
('PAP-013', 'Cinta canela 48mm x 40m',              '',                                                   'Papelería', 'Pieza',    32.00, 1, NOW(), NOW()),
('PAP-014', 'Marcador permanente negro',            'Punta gruesa, tinta indeleble',                      'Papelería', 'Pieza',    22.00, 1, NOW(), NOW()),
('PAP-015', 'Marcador para pizarrón (caja 4)',      'Negro, azul, rojo, verde',                           'Papelería', 'Caja',     95.00, 1, NOW(), NOW()),
('PAP-016', 'Post-it 76x76mm (paq 3 blocks)',       '100 hojas c/u, amarillo',                            'Papelería', 'Paquete',  75.00, 1, NOW(), NOW()),
('PAP-017', 'Etiquetas adhesivas blancas carta',    '10 etiquetas por hoja, 100 hojas',                   'Papelería', 'Paquete',  85.00, 1, NOW(), NOW()),
('PAP-018', 'Tóner compatible HP LaserJet',         'Especificar modelo de impresora al comprar',         'Papelería', 'Pieza',   650.00, 1, NOW(), NOW()),
('PAP-019', 'Cartucho de tinta (color)',            'Especificar modelo de impresora al comprar',         'Papelería', 'Pieza',   280.00, 1, NOW(), NOW()),
('PAP-020', 'Cartucho de tinta (negro)',            'Especificar modelo de impresora al comprar',         'Papelería', 'Pieza',   220.00, 1, NOW(), NOW()),
('PAP-021', 'Sobre manila carta',                   '',                                                   'Papelería', 'Pieza',     5.00, 1, NOW(), NOW()),
('PAP-022', 'Sobre manila oficio',                  '',                                                   'Papelería', 'Pieza',     7.00, 1, NOW(), NOW()),
('PAP-023', 'Engrapadora estándar',                 'Capacidad 20 hojas',                                 'Papelería', 'Pieza',   145.00, 1, NOW(), NOW()),
('PAP-024', 'Perforadora 2 orificios',              'Capacidad 30 hojas',                                 'Papelería', 'Pieza',   165.00, 1, NOW(), NOW()),

-- ============================================================================
-- INSUMOS MÉDICOS
-- ============================================================================
('MED-001', 'Guantes de látex desechables (caja 100)', 'Talla M, sin polvo',                             'Insumos Médicos', 'Caja',    185.00, 1, NOW(), NOW()),
('MED-002', 'Guantes de nitrilo desechables (caja 100)','Talla M, sin polvo, azul',                      'Insumos Médicos', 'Caja',    220.00, 1, NOW(), NOW()),
('MED-003', 'Cubrebocas desechable (caja 50)',      'Tricapa, con clip nasal',                            'Insumos Médicos', 'Caja',     95.00, 1, NOW(), NOW()),
('MED-004', 'Alcohol isopropílico 1L',              '70%, para antisepsia y desinfección',                'Insumos Médicos', 'Pieza',    85.00, 1, NOW(), NOW()),
('MED-005', 'Gasas estériles 10x10cm (caja 40)',    'Tejido plano, individualmente empacadas',            'Insumos Médicos', 'Caja',    145.00, 1, NOW(), NOW()),
('MED-006', 'Vendas elásticas 10cm x 5m',           '',                                                   'Insumos Médicos', 'Pieza',    45.00, 1, NOW(), NOW()),
('MED-007', 'Tela adhesiva (micropore) 2.5cm',      'Papel, color piel, 10m',                             'Insumos Médicos', 'Pieza',    38.00, 1, NOW(), NOW()),
('MED-008', 'Jeringas desechables 5ml (caja 100)',  'Con aguja 21G, estériles',                           'Insumos Médicos', 'Caja',    280.00, 1, NOW(), NOW()),
('MED-009', 'Jeringas desechables 10ml (caja 100)', 'Con aguja 21G, estériles',                           'Insumos Médicos', 'Caja',    320.00, 1, NOW(), NOW()),
('MED-010', 'Recipiente punzocortantes 1.5L',       'RPBI, tapa roja',                                    'Insumos Médicos', 'Pieza',    65.00, 1, NOW(), NOW()),
('MED-011', 'Tiras reactivas glucosa (frasco 50)',  'Para glucómetro estándar',                           'Insumos Médicos', 'Frasco',  285.00, 1, NOW(), NOW()),
('MED-012', 'Termómetro digital axilar',            'Con alarma de fiebre',                               'Insumos Médicos', 'Pieza',   145.00, 1, NOW(), NOW()),
('MED-013', 'Solución salina fisiológica 1L',       'Cloruro de sodio 0.9%',                              'Insumos Médicos', 'Pieza',    38.00, 1, NOW(), NOW()),
('MED-014', 'Paracetamol 500mg (caja 20 tab)',      'Analgésico/antipirético de uso general',             'Insumos Médicos', 'Caja',     25.00, 1, NOW(), NOW()),
('MED-015', 'Ibuprofeno 400mg (caja 20 tab)',       'Antiinflamatorio de uso general',                    'Insumos Médicos', 'Caja',     38.00, 1, NOW(), NOW()),
('MED-016', 'Antidiarreico (loperamida) 2mg caja', '12 cápsulas',                                        'Insumos Médicos', 'Caja',     45.00, 1, NOW(), NOW()),
('MED-017', 'Electrolitos orales (sobre x 10)',     'Para hidratación oral',                              'Insumos Médicos', 'Sobre',    12.00, 1, NOW(), NOW()),
('MED-018', 'Bata desechable (paq 10)',             'Para uso médico o aislamiento',                      'Insumos Médicos', 'Paquete', 180.00, 1, NOW(), NOW()),
('MED-019', 'Prueba de antidoping (orina, 5 paneles)', 'Detecta: THC, COC, AMP, MET, OPI',              'Insumos Médicos', 'Pieza',   145.00, 1, NOW(), NOW()),
('MED-020', 'Prueba de antidoping (orina, 12 paneles)','Multidroga ampliada',                            'Insumos Médicos', 'Pieza',   220.00, 1, NOW(), NOW()),

-- ============================================================================
-- ALIMENTOS
-- ============================================================================
('ALI-001', 'Arroz blanco extra largo',             '',                                                   'Alimentos', 'Kilo',     25.00, 1, NOW(), NOW()),
('ALI-002', 'Frijol negro',                         '',                                                   'Alimentos', 'Kilo',     30.00, 1, NOW(), NOW()),
('ALI-003', 'Aceite vegetal 1L',                    '',                                                   'Alimentos', 'Pieza',    42.00, 1, NOW(), NOW()),
('ALI-004', 'Sal de cocina 1kg',                    '',                                                   'Alimentos', 'Kilo',     12.00, 1, NOW(), NOW()),
('ALI-005', 'Azúcar blanca 1kg',                    '',                                                   'Alimentos', 'Kilo',     22.00, 1, NOW(), NOW()),
('ALI-006', 'Harina de trigo 1kg',                  '',                                                   'Alimentos', 'Kilo',     28.00, 1, NOW(), NOW()),
('ALI-007', 'Tortillas de maíz (kilo)',             'Frescas',                                            'Alimentos', 'Kilo',     20.00, 1, NOW(), NOW()),
('ALI-008', 'Huevo blanco (caja 30)',               '',                                                   'Alimentos', 'Caja',     95.00, 1, NOW(), NOW()),
('ALI-009', 'Leche entera 1L',                      '',                                                   'Alimentos', 'Litro',    24.00, 1, NOW(), NOW()),
('ALI-010', 'Pan de caja blanco',                   '680g',                                               'Alimentos', 'Pieza',    45.00, 1, NOW(), NOW()),
('ALI-011', 'Café molido 250g',                     '',                                                   'Alimentos', 'Pieza',    65.00, 1, NOW(), NOW()),
('ALI-012', 'Té de manzanilla (caja 25 sobres)',    '',                                                   'Alimentos', 'Caja',     28.00, 1, NOW(), NOW()),
('ALI-013', 'Avena en hojuelas 1kg',               '',                                                   'Alimentos', 'Kilo',     38.00, 1, NOW(), NOW()),
('ALI-014', 'Pasta para sopa 500g',                 'Fideo, macarrón o espagueti',                        'Alimentos', 'Pieza',    18.00, 1, NOW(), NOW()),
('ALI-015', 'Atún en lata 140g',                   '',                                                   'Alimentos', 'Pieza',    22.00, 1, NOW(), NOW()),
('ALI-016', 'Caldo de pollo en cubo (caja 24)',     '',                                                   'Alimentos', 'Caja',     38.00, 1, NOW(), NOW()),
('ALI-017', 'Salsa de tomate 210g',                 '',                                                   'Alimentos', 'Pieza',    15.00, 1, NOW(), NOW()),
('ALI-018', 'Chiles secos (ancho/mulato/pasilla)',  'Para preparación de salsas y caldos',                'Alimentos', 'Kilo',     65.00, 1, NOW(), NOW()),
('ALI-019', 'Azúcar morena 1kg',                    '',                                                   'Alimentos', 'Kilo',     28.00, 1, NOW(), NOW()),
('ALI-020', 'Agua purificada garrafón 20L',         '',                                                   'Alimentos', 'Pieza',    40.00, 1, NOW(), NOW()),

-- ============================================================================
-- MANTENIMIENTO
-- ============================================================================
('MAN-001', 'Foco LED A19 9W (paq 4)',             'Base E27, luz blanca 6500K',                         'Mantenimiento', 'Paquete',  95.00, 1, NOW(), NOW()),
('MAN-002', 'Foco LED tubular T8 18W',             'Para luminaria de oficina',                           'Mantenimiento', 'Pieza',    85.00, 1, NOW(), NOW()),
('MAN-003', 'Pilas AA alcalinas (paq 4)',           '',                                                   'Mantenimiento', 'Paquete',  38.00, 1, NOW(), NOW()),
('MAN-004', 'Pilas AAA alcalinas (paq 4)',          '',                                                   'Mantenimiento', 'Paquete',  38.00, 1, NOW(), NOW()),
('MAN-005', 'Extensión eléctrica 3 contactos 3m',  'Con supresión de picos',                              'Mantenimiento', 'Pieza',   145.00, 1, NOW(), NOW()),
('MAN-006', 'Cinta eléctrica aislante',            '19mm x 9m',                                          'Mantenimiento', 'Pieza',    28.00, 1, NOW(), NOW()),
('MAN-007', 'Silicón blanco 280ml (cartucho)',     'Para sellado de grietas y azulejos',                  'Mantenimiento', 'Pieza',    85.00, 1, NOW(), NOW()),
('MAN-008', 'Pintura vinílica blanca 4L',          'Para interiores',                                     'Mantenimiento', 'Cubo',    285.00, 1, NOW(), NOW()),
('MAN-009', 'Lija al agua #220 (hoja)',            '',                                                   'Mantenimiento', 'Pieza',    12.00, 1, NOW(), NOW()),
('MAN-010', 'Thinner acrílico 1L',                 '',                                                   'Mantenimiento', 'Pieza',    55.00, 1, NOW(), NOW()),
('MAN-011', 'Clavos con cabeza 2 pulgadas (kilo)', '',                                                   'Mantenimiento', 'Kilo',     45.00, 1, NOW(), NOW()),
('MAN-012', 'Tornillos autorroscantes (caja 100)', '1 pulgada, cabeza plana',                             'Mantenimiento', 'Caja',     38.00, 1, NOW(), NOW()),
('MAN-013', 'Taquetes (caja 100)',                 '6mm, plástico',                                      'Mantenimiento', 'Caja',     32.00, 1, NOW(), NOW()),
('MAN-014', 'Candado con llave 40mm',              '',                                                   'Mantenimiento', 'Pieza',    95.00, 1, NOW(), NOW()),
('MAN-015', 'Llave para agua (llave Stillson)',    '14 pulgadas',                                        'Mantenimiento', 'Pieza',   185.00, 1, NOW(), NOW()),

-- ============================================================================
-- LITERATURA (12 PASOS / TERAPIA)
-- ============================================================================
('LIT-001', 'Libro Grande de AA',                  'Alcoholics Anonymous, 4ª edición en español',        'Literatura', 'Pieza',   280.00, 1, NOW(), NOW()),
('LIT-002', 'Doce Pasos y Doce Tradiciones (AA)',  'Edición oficial AA World Services',                  'Literatura', 'Pieza',   180.00, 1, NOW(), NOW()),
('LIT-003', 'El Libro Azul de NA',                 'Narcotics Anonymous, edición en español',            'Literatura', 'Pieza',   220.00, 1, NOW(), NOW()),
('LIT-004', 'Viviendo el Día (24 horas)',           'Meditaciones diarias para la recuperación',          'Literatura', 'Pieza',   150.00, 1, NOW(), NOW()),
('LIT-005', 'Reflexiones Diarias AA',              'Colección de pensamientos de recuperación',          'Literatura', 'Pieza',   120.00, 1, NOW(), NOW()),
('LIT-006', 'Literatura Al-Anon — Viviendo con un Alcohólico', '',                                       'Literatura', 'Pieza',   180.00, 1, NOW(), NOW()),
('LIT-007', 'Cuaderno de trabajo — Paso 1 al 12', 'Material de trabajo terapéutico',                    'Literatura', 'Pieza',    95.00, 1, NOW(), NOW()),
('LIT-008', 'Guía de facilitadores terapia grupal','Para uso interno del personal clínico',              'Literatura', 'Pieza',   350.00, 1, NOW(), NOW()),

-- ============================================================================
-- RECONOCIMIENTOS
-- ============================================================================
('REC-001', 'Medalla recuperación 30 días',        'Metal dorado con escudo institucional',              'Reconocimientos', 'Pieza',  85.00, 1, NOW(), NOW()),
('REC-002', 'Medalla recuperación 60 días',        'Metal plateado con escudo institucional',            'Reconocimientos', 'Pieza',  85.00, 1, NOW(), NOW()),
('REC-003', 'Medalla recuperación 90 días',        'Metal dorado con relieve, 3 meses',                  'Reconocimientos', 'Pieza',  95.00, 1, NOW(), NOW()),
('REC-004', 'Medalla recuperación 6 meses',        'Con número 6 y leyenda de recuperación',             'Reconocimientos', 'Pieza', 105.00, 1, NOW(), NOW()),
('REC-005', 'Medalla recuperación 1 año',          'Especial, con grabado de fecha',                     'Reconocimientos', 'Pieza', 145.00, 1, NOW(), NOW()),
('REC-006', 'Diploma de egreso',                   'Papel couché 200g, impresión a color, tamaño carta', 'Reconocimientos', 'Pieza',  45.00, 1, NOW(), NOW()),
('REC-007', 'Diploma certificación 12 pasos',      'Papel couché 200g, impresión a color, oficio',      'Reconocimientos', 'Pieza',  55.00, 1, NOW(), NOW()),
('REC-008', 'Fichas de reconocimiento (paq 50)',   'Fichas plastificadas con logo institucional',        'Reconocimientos', 'Paquete',120.00, 1, NOW(), NOW());

-- ============================================================================
-- Total: 96 artículos en 7 categorías
-- ============================================================================
