<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit();
}
if (!isset($_SESSION['id_empresa_actual'])) {
    header('Location: dashboard.php');
    exit();
}

$pageStyles = ['css/modules.css']; // invoca los estilos del módulo
require_once 'includes/db_connection.php';
require_once 'includes/header.php';
?>

<div class="container mt-4">
    <div class="module-container">
        <div class="module-header">
            <h2 class="module-title">8. ANÁLISIS EXTERNO MICROENTORNO: MATRIZ DE PORTER</h2>
        </div>

        <div class="module-content">
            <div class="explanation-box p-4 mb-5">
                <p>El Modelo de las 5 Fuerzas de Porter estudia un determinado negocio en función de la amenaza de nuevos competidores y productos sustitutivos, así como el poder de negociación de los proveedores y clientes, teniendo en cuenta el grado de competencia del sector. Esto proporciona una clara imagen de la situación competitiva de un mercado en concreto. El conjunto de las cinco fuerzas determina la intensidad competitiva, la rentabilidad del sector y, de forma derivada, las posibilidades futuras de éste. Por ejemplo, si un sector está obteniendo rendimientos escasos, es dudoso que disponga de recursos para financiar el desarrollo de productos sustitutivos dentro del mismo sector.</p>
            </div>


    <div class="examples-card">
        <div class="examples-header">Diagrama de las 5 Fuerzas de Porter</div>
        <div class="examples-body">
            <div class="porter-diagrama">

        <div class="fuerza fuerza1">
            <div class="numero">1</div>
            Amenaza de<br>entrada de<br>nuevos competidores
        </div>

        <div class="fuerza fuerza2">
            <div class="numero">2</div>
            Competidores<br>Rivalidad entre las<br>Empresas del sector
        </div>

        <div class="fuerza fuerza3">
            <div class="numero">3</div>
            Amenaza de<br>llegada de<br>nuevos productos<br>sustitutivos
        </div>

        <div class="fuerza fuerza4">
            <div class="numero">4</div>
            Posición de<br>fuerza de<br>proveedores
        </div>

        <div class="fuerza fuerza5">
            <div class="numero">5</div>
            Posición de<br>fuerza de<br>clientes
        </div>

        <div class="contexto-container">
            <div class="numero">6</div>
            <div class="contexto-texto">
                Contexto
                <span>Capaces de<br>emitir normas</span>
            </div>
        </div>

        <div class="eje-estabilidad">Eje de estabilidad</div>
        <div class="eje-valor">Eje de creación de valor</div>

            </div>
        </div>
    </div>

            <div class="examples-card">
                <div class="examples-header">Amenaza de nuevos entrantes</div>
                <div class="examples-body">
                    <p>La aparición de nuevas empresas en el sector supone un incremento de recursos, de capacidad y, en principio, un intento de obtener una participación en el mercado a costa de otros que ya la tenían. La posibilidad de entrar en un sector depende fundamentalmente de dos factores: la capacidad de reacción de las empresas que ya están (tecnológica, financiera, productiva, etc.) y las denominadas barreras de entrada (obstáculos para el ingreso). Entre las barreras de entrada, las más características son:</p>
    <ul>
        <li><strong>Economía de escala:</strong>Reducción de costes unitarios debido al volumen (vinculada a menudo a reducciones por efecto experiencia), como por ejemplo, coches, aviones…</li>
        <li><strong>Grado de diferenciación:</strong>La fidelidad de los clientes obliga a realizar inversiones muy grandes (y arriesgadas) para desalojar al suministrador tradicional. Crítico en los mercados en los que la confianza es fundamental (bancos, farmacéuticas, etc.)</li>
        <li><strong>Necesidades de capital:</strong>Las necesidades de capital, especialmente cuando éste tiene que ser desembolsado inicialmente o su recuperación, en caso de fallo, es difícil, constituye una barrera muy importante (coches, acero, etc.)</li>
        <li><strong>Costes de cambio:</strong>Existen multitud de productos y servicios en los que el comprador tiene que asumir un coste extra si quiere cambiar de proveedor, principalmente por aspectos logísticos (entrenamiento, repuestos, almacenes, etc.)</li>
        <li><strong>Acceso a los canales de distribución</strong>El control de los canales de distribución puede dificultar seriamente el acceso a un mercado. El canal puede cargar sobreprecios y los competidores bajar los suyos.</li>
        <li><strong>Otros factores:</strong>Dentro de este apartado podemos incluir las patentes, el acceso privilegiado a materias primas, la ubicación, las ayudas gubernamentales, etc.</li>
    </ul>
                </div>
            </div>

            <div class="examples-card">
                <div class="examples-header">Rivalidad de los competidores</div>
                <div class="examples-body">
                    <p>Rivalidad de los competidores. La rivalidad aparece cuando uno o varios competidores sienten la presión o ven la oportunidad de mejorar. El grado de rivalidad depende de una serie de factores estructurales, entre los que podemos destacar:</p>
    <ul>
        <li><strong>Gran número de competidores, o competidores muy equilibrados.</strong> ...</li>
        <li><strong>Crecimiento lento del mercado:</strong>Cuando los mercados se estancan, la única forma de mejorar los resultados propios es arrebatar cuota a la competencia.</li>
        <li><strong>Costes fijos o de almacenamiento elevados:</strong>Al darse esa situación, es necesario hacer un gran esfuerzo para operar a plena capacidad, o al menos por encima del punto muerto.</li>
        <li><strong>Baja diferenciación de productos:</strong>El consumidor se ve atraído por el precio, y los competidores tenderán a bajarlo.</li>
        <li><strong>Intereses estratégicos:</strong>En determinados mercados, puede ocurrir que varias empresas importantes intenten, de forma simultánea, establecer una posición sólida y utilicen para ello recursos desproporcionados.</li>
        <li><strong>Barreras de salida:</strong>Cuando los competidores tienen dificultades para salir de un mercado que ha perdido interés, mantendrán una intensidad competitiva alta, si las barreras de salida son importantes. Entre las barreras de salida podemos destacar los activos especializados, los costes fijos de salida, las restricciones sociales o las barreras emocionales.</li>
    </ul>
                </div>
            </div>

            <div class="examples-card">
                <div class="examples-header">Presión de los productos sustitutivos</div>
                <div class="examples-body">
                    <p>El nivel de precio/calidad de los productos sustitutivos limita el nivel de precios de la industria. Los productos sustitutivos pueden ser fabricados por empresas pertenecientes o ajenas al sector (situación peligrosa). Las empresas del sector pueden reaccionar en bloque, no hacerlo en absoluto, o cambiar de necesidad satisfecha adaptando el producto (un crucero no puede competir con el avión en el transporte de viajeros, pero es un medio de vacaciones de lujo inigualable). Desde la óptica estratégica, hay que prestar mucha atención a los "sustitutivos no evidentes" (ejemplo, videoconferencia contra hotel más avión).</p>
                </div>
            </div>

            <div class="examples-card">
                <div class="examples-header">Poder de negociación de los compradores/clientes</div>
                <div class="examples-body">
                    <p>Los compradores fuerzan los precios a la baja y la calidad al alza, en perjuicio del beneficio de la industria. Su poder aumenta si:</p>
    <ul>
        <li>Están concentrados, o compran grandes volúmenes relativos.</li>
        <li>El coste de la materia prima es importante.</li>
        <li>Los productos no están diferenciados.</li>
        <li>El coste de cambiar de proveedor es pequeño.</li>
        <li>No hay amenaza de integración.</li>
        <li>Tienen información total.</li>
        <li>La calidad no es importante.</li>
    </ul>
                </div>
            </div>

            <div class="examples-card">
                <div class="examples-header">Poder de negociación de los proveedores</div>
                <div class="examples-body">
                    <p>Los proveedores poderosos pueden amenazar con subir los precios y/o disminuir la calidad. Las empresas del sector pueden ver disminuidos sus beneficios si no consiguen repercutir los incrementos al consumidor final. Su poder aumenta si:</p>
    <ul>
        <li>Están más concentrados que el sector que compra.</li>
        <li>No compiten con sustitutivos.</li>
        <li>El comprador no es cliente importante.</li>
        <li>El producto es importante para el comprador.</li>
        <li>El producto está diferenciado.</li>
        <li>Representan una amenaza de integración.</li>
    </ul>
                </div>
            </div>

            <p class="conclusion"><em>Según Porter, estas fuerzas se encuentran en interacción y cambio permanente. Nuestro objetivo será situar a nuestra empresa en una posición en la que se pueda defender de las amenazas que las fuerzas competitivas plantean.</em></p>

            <div class="d-flex justify-content-between mt-4">
                <a href="autodiagnostico_bdcg.php" class="btn btn-nav">&laquo; Autodiagnostico BCG</a>
                <a href="dashboard.php" class="btn btn-nav-outline">Volver al Índice</a>
                <a href="matriz_came.php" class="btn btn-save">Siguiente: Matriz Came &raquo;</a>
            </div>
        </div>
    </div>
</div>

<style>
    /* =================================================== */
    /* === ESTILOS PORTER (V4 - BLINDAJE ANTI-CONFLICTOS) === */
    /* =================================================== */

    /* Contenedor principal */
    section.module .porter-diagrama {
        position: relative !important;
        width: 800px !important;
        height: 550px !important;
        margin: 40px auto !important;
        border: 2px dotted #007a99 !important;
        border-radius: 12px !important;
        background-color: #f9fafb !important;
        box-sizing: border-box !important;
        z-index: 1;
    }

    /* Eje vertical punteado */
    section.module .porter-diagrama::before {
        content: "" !important;
        position: absolute !important;
        left: 50% !important;
        top: 20px !important;
        bottom: 20px !important;
        border-left: 2px dashed #b0c4de !important;
        z-index: 0 !important;
    }
    
    /* Eje horizontal punteado */
    section.module .porter-diagrama::after {
        content: "" !important;
        position: absolute !important;
        top: 50% !important;
        left: 20px !important;
        right: 20px !important;
        border-top: 2px dashed #b0c4de !important;
        z-index: 0 !important;
    }

    /* Estilo base de las fuerzas */
    section.module .porter-diagrama .fuerza {
        position: absolute !important;
        background-color: #198ea6 !important;
        color: #fff !important;
        font-weight: 600 !important;
        text-align: center !important;
        line-height: 1.4em !important;
        padding: 20px 14px 12px 14px !important;
        border-radius: 6px !important;
        box-shadow: 0 3px 6px rgba(0,0,0,0.15) !important;
        z-index: 2 !important;
        box-sizing: border-box !important;
        /* Reset de propiedades conflictivas */
        writing-mode: horizontal-tb !important; 
        text-orientation: mixed !important;
        transform: none !important;
    }

    /* Pseudo-elementos para las flechas (forzados) */
    section.module .porter-diagrama .fuerza::after {
        content: "" !important;
        position: absolute !important;
        border-style: solid !important;
        width: 0 !important; /* Asegurar que no tengan ancho */
        height: 0 !important; /* Asegurar que no tengan alto */
        /* Reset por si acaso */
        background: none !important;
        border-width: 0; 
    }

    /* 1. Flecha superior */
    section.module .porter-diagrama .fuerza1 {
        top: 30px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        width: 260px !important;
    }
    section.module .porter-diagrama .fuerza1::after {
        bottom: -18px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        border-width: 18px 30px 0 30px !important;
        border-color: #198ea6 transparent transparent transparent !important;
    }

    /* 2. Centro */
    section.module .porter-diagrama .fuerza2 {
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        background-color: #136b7e !important;
        width: 290px !important;
        border-radius: 10px !important;
    }
    section.module .porter-diagrama .fuerza2::after {
        content: none !important; /* El centro no tiene flecha */
    }

    /* 3. Flecha inferior */
    section.module .porter-diagrama .fuerza3 {
        bottom: 30px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        width: 260px !important;
    }
    section.module .porter-diagrama .fuerza3::after {
        top: -18px !important;
        left: 50% !important;
        transform: translateX(-50%) rotate(180deg) !important;
        border-width: 18px 30px 0 30px !important;
        border-color: #198ea6 transparent transparent transparent !important;
    }

    /* 4. Flecha izquierda */
    section.module .porter-diagrama .fuerza4 {
        top: 50% !important;
        left: 30px !important;
        transform: translateY(-50%) !important;
        width: 220px !important;
        padding: 20px 14px 12px 14px !important;
        writing-mode: horizontal-tb !important;
        text-orientation: mixed !important;
        white-space: normal !important;
    }
    section.module .porter-diagrama .fuerza4::after {
        top: 50% !important;
        right: -18px !important;
        transform: translateY(-50%) rotate(270deg) !important;
        border-width: 18px 30px 0 30px !important;
        border-color: #198ea6 transparent transparent transparent !important;
    }

    /* 5. Flecha derecha */
    section.module .porter-diagrama .fuerza5 {
        top: 50% !important;
        right: 30px !important;
        transform: translateY(-50%) !important;
        width: 220px !important;
        padding: 20px 14px 12px 14px !important;
        writing-mode: horizontal-tb !important;
        text-orientation: mixed !important;
        white-space: normal !important;
    }
    section.module .porter-diagrama .fuerza5::after {
        top: 50% !important;
        left: -18px !important;
        transform: translateY(-50%) rotate(90deg) !important;
        border-width: 18px 30px 0 30px !important;
        border-color: #198ea6 transparent transparent transparent !important;
    }

    /* Números circulares */
    section.module .porter-diagrama .numero {
        position: absolute !important;
        top: -14px !important;
        left: -14px !important;
        background: #198ea6 !important;
        color: #fff !important;
        width: 28px !important;
        height: 28px !important;
        border-radius: 50% !important;
        font-size: 14px !important;
        line-height: 28px !important;
        text-align: center !important;
        font-weight: bold !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2) !important;
        z-index: 3 !important;
        transform: none !important; /* Reset */
    }

    /* Número del centro */
    section.module .porter-diagrama .fuerza2 .numero {
        background: #136b7e !important;
    }
    
    /* Números de flechas verticales (Fuerza 4 y 5) */
    section.module .porter-diagrama .fuerza4 .numero,
    section.module .porter-diagrama .fuerza5 .numero {
        top: -14px !important;
        left: -14px !important;
        transform: none !important;
    }

    /* 6. Contexto */
    section.module .porter-diagrama .contexto-container {
        position: absolute !important;
        top: 15px !important;
        right: 20px !important;
        z-index: 2 !important;
        text-align: left !important;
        transform: none !important;
    }
    section.module .porter-diagrama .contexto-container .numero {
        position: static !important;
        display: inline-block !important;
        vertical-align: top !important;
        margin-right: 8px !important;
    }
    section.module .porter-diagrama .contexto-texto {
        display: inline-block !important;
        vertical-align: top !important;
        color: #333 !important;
        font-weight: 600 !important;
        font-size: 15px !important;
        position: relative !important;
        padding-left: 50px !important;
    }
    section.module .porter-diagrama .contexto-texto span {
        display: block !important;
        font-size: 13px !important;
        color: #333 !important;
        font-weight: 400 !important;
    }
    
    /* Flecha para el Contexto */
    section.module .porter-diagrama .contexto-texto::before {
        content: "" !important;
        position: absolute !important;
        left: 0 !important;
        top: 8px !important;
        width: 40px !important;
        height: 2px !important;
        background: #333 !important;
        transform: rotate(-30deg) !important;
        transform-origin: left center !important;
    }
    section.module .porter-diagrama .contexto-texto::after {
        content: "" !important;
        position: absolute !important;
        left: 36px !important;
        top: 2px !important;
        border-style: solid !important;
        border-width: 5px 0 5px 7px !important;
        border-color: transparent transparent transparent #333 !important;
        transform: rotate(-30deg) !important;
    }

    /* Etiquetas de los ejes */
    section.module .porter-diagrama .eje-estabilidad,
    section.module .porter-diagrama .eje-valor {
        position: absolute !important;
        color: #333 !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        z-index: 1 !important;
    }
    section.module .porter-diagrama .eje-estabilidad {
        bottom: -5px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
    }
    section.module .porter-diagrama .eje-valor {
        top: 50% !important;
        right: -90px !important;
        transform: translateY(-50%) rotate(-90deg) !important;
    }
</style>

<?php
require_once 'includes/footer.php';
?>