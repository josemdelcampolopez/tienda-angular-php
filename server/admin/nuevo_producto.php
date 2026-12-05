<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . "/head.php"; ?>
<title>Nuevo reloj · Diez y Diez</title>
</head>
<body>
<?php include __DIR__ . "/menu.php"; ?>
<main class="pagina formulario-reloj">
        <h1>Registrar nuevo reloj</h1>
        <p>Introduce los datos del producto.</p>

        <form class="panel" method="post" action="guardar_producto.php" enctype="multipart/form-data">

            <label for="portada" class="campo-completo">
                PORTADA
                <input type="file" id="portada" name="portada">
            </label>

            <label for="sku">
                SKU
                <input type="text" id="sku" name="sku" maxlength="30">
            </label>

            <label for="marca">
                Marca
                <input type="text" id="marca" name="marca" maxlength="80">
            </label>

            <label for="modelo">
                Modelo
                <input type="text" id="modelo" name="modelo" maxlength="120">
            </label>

            <label for="categoria">
                Categoría
                <select id="categoria" name="categoria">
                    <option value="">Selecciona una categoría</option>
                    <option value="Automatico">Automático</option>
                    <option value="Cronografo">Cronógrafo</option>
                    <option value="Buceo">Buceo</option>
                    <option value="Vestir">Vestir</option>
                    <option value="Smartwatch">Smartwatch</option>
                    <option value="Deportivo">Deportivo</option>
                </select>
            </label>

            <label for="tipo_movimiento">
                Tipo de movimiento
                <select id="tipo_movimiento" name="tipo_movimiento">
                    <option value="">Selecciona un movimiento</option>
                    <option value="Automatico">Automático</option>
                    <option value="Mecanico Manual">Mecánico manual</option>
                    <option value="Cuarzo">Cuarzo</option>
                    <option value="Solar">Solar</option>
                    <option value="Smart">Smart</option>
                </select>
            </label>

            <label for="material_caja">
                Material de la caja
                <input type="text" id="material_caja" name="material_caja" maxlength="80">
            </label>

            <label for="material_correa">
                Material de la correa
                <input type="text" id="material_correa" name="material_correa" maxlength="80">
            </label>

            <label for="diametro_mm">
                Diámetro (mm)
                <input type="number" id="diametro_mm" name="diametro_mm" min="0" step="0.1">
            </label>

            <label for="resistencia_agua_atm">
                Resistencia al agua (ATM)
                <input type="number" id="resistencia_agua_atm" name="resistencia_agua_atm" min="0" step="1" value="3">
            </label>

            <label for="precio">
                Precio
                <input type="number" id="precio" name="precio" min="0" step="0.01">
            </label>

            <label for="stock">
                Stock
                <input type="number" id="stock" name="stock" min="0" step="1" value="0">
            </label>

            <label for="descripcion" class="campo-completo">
                Descripción
                <textarea id="descripcion" name="descripcion" rows="5"></textarea>
            </label>

            <div class="campo-completo">
                <button class="boton" type="submit">Registrar reloj</button>
            </div>
        </form>
    </main>
<footer class="admin-pie marca">Diez y Diez</footer>
</body>
</html>
