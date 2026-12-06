USE MRestrDB;

START TRANSACTION;

INSERT INTO ofertas (nombre, descripcion, tipo, valor, fecha_inicio, fecha_fin, activa)
SELECT 'Starter favourite', 'Enjoy a little saving on a Mediterranean starter.', 'descuento', 15,
       CURRENT_TIMESTAMP, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY), TRUE
WHERE NOT EXISTS (SELECT 1 FROM ofertas WHERE nombre = 'Starter favourite');

INSERT INTO ofertas (nombre, descripcion, tipo, valor, fecha_inicio, fecha_fin, activa)
SELECT 'Pasta night', 'A special price on our creamy basil pasta.', 'descuento', 10,
       CURRENT_TIMESTAMP, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY), TRUE
WHERE NOT EXISTS (SELECT 1 FROM ofertas WHERE nombre = 'Pasta night');

INSERT INTO ofertas (nombre, descripcion, tipo, valor, fecha_inicio, fecha_fin, activa)
SELECT 'A refreshing deal', 'Save on a fresh homemade lemonade.', 'descuento', 20,
       CURRENT_TIMESTAMP, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY), TRUE
WHERE NOT EXISTS (SELECT 1 FROM ofertas WHERE nombre = 'A refreshing deal');

INSERT INTO ofertas (nombre, descripcion, tipo, valor, fecha_inicio, fecha_fin, activa)
SELECT 'Lemonade 2 for 1', 'Add two lemonades to your cart and pay for one.', '2x1', NULL,
       CURRENT_TIMESTAMP, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY), TRUE
WHERE NOT EXISTS (SELECT 1 FROM ofertas WHERE nombre = 'Lemonade 2 for 1');

INSERT INTO ofertas (nombre, descripcion, tipo, valor, fecha_inicio, fecha_fin, activa)
SELECT 'Pasta and lemonade combo', 'Creamy basil pasta with a fresh homemade lemonade.', 'combo', 14.00,
       CURRENT_TIMESTAMP, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY), TRUE
WHERE NOT EXISTS (SELECT 1 FROM ofertas WHERE nombre = 'Pasta and lemonade combo');

INSERT IGNORE INTO oferta_producto (oferta_id, producto_id)
SELECT o.id, p.id
FROM ofertas AS o
INNER JOIN productos AS p ON p.nombre = 'Mediterranean hummus'
WHERE o.nombre = 'Starter favourite';

INSERT IGNORE INTO oferta_producto (oferta_id, producto_id)
SELECT o.id, p.id
FROM ofertas AS o
INNER JOIN productos AS p ON p.nombre = 'Creamy basil pasta'
WHERE o.nombre = 'Pasta night';

INSERT IGNORE INTO oferta_producto (oferta_id, producto_id)
SELECT o.id, p.id
FROM ofertas AS o
INNER JOIN productos AS p ON p.nombre = 'Homemade lemonade'
WHERE o.nombre = 'A refreshing deal';

INSERT IGNORE INTO oferta_producto (oferta_id, producto_id)
SELECT o.id, p.id
FROM ofertas AS o
INNER JOIN productos AS p ON p.nombre = 'Homemade lemonade'
WHERE o.nombre = 'Lemonade 2 for 1';

INSERT IGNORE INTO oferta_producto (oferta_id, producto_id)
SELECT o.id, p.id
FROM ofertas AS o
INNER JOIN productos AS p ON p.nombre IN ('Creamy basil pasta', 'Homemade lemonade')
WHERE o.nombre = 'Pasta and lemonade combo';

COMMIT;

SELECT o.id, o.nombre, o.tipo, o.valor,
       GROUP_CONCAT(p.nombre ORDER BY p.nombre SEPARATOR ', ') AS products
FROM ofertas AS o
LEFT JOIN oferta_producto AS op ON op.oferta_id = o.id
LEFT JOIN productos AS p ON p.id = op.producto_id
WHERE o.nombre IN (
    'Starter favourite',
    'Pasta night',
    'A refreshing deal',
    'Lemonade 2 for 1',
    'Pasta and lemonade combo'
)
GROUP BY o.id, o.nombre, o.tipo, o.valor
ORDER BY o.id;
