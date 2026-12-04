-- Asocia la foto solicitada a Morada Street sin tocar otros productos ni pedidos.
UPDATE productos
SET imagen = 'morada-street.png',
    color = '#33264a'
WHERE id = 6
  AND nombre = 'Morada Street';
