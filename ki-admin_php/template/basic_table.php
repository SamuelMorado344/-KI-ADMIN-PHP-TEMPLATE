<!DOCTYPE html>
<html lang="en">

<head>
<?php include('../layout/meta.php') ?>
    <!-- css -->
    <?php include('../layout/css.php'); ?>
    <style>
        .builder-wrapper {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .field-chip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.8rem 1rem;
            border: 1px solid var(--bs-border-color, #e5e7eb);
            border-radius: 0.75rem;
            background: #fff;
            box-shadow: 0 8px 24px rgba(17, 24, 39, 0.04);
            cursor: grab;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .field-chip:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 30px rgba(17, 24, 39, 0.08);
        }

        .field-chip .label {
            font-weight: 600;
            color: #111827;
            letter-spacing: 0.01em;
        }

        .field-chip .hint {
            font-size: 12px;
            color: #6b7280;
        }

        .drop-grid {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.75rem;
            min-height: 220px;
            padding: 0.75rem;
            border: 2px dashed #cbd5e1;
            border-radius: 1rem;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.04), rgba(79, 70, 229, 0.04));
        }

        @media (max-width: 1200px) {
            .drop-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 992px) {
            .drop-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 576px) {
            .drop-grid {
                grid-template-columns: repeat(1, minmax(0, 1fr));
            }
        }

        .drop-item {
            position: relative;
            padding: 0.85rem 0.9rem;
            border-radius: 0.85rem;
            border: 1px dashed #a5b4fc;
            background: #fff;
            box-shadow: 0 6px 18px rgba(79, 70, 229, 0.08);
            color: #1f2937;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            cursor: grab;
        }

        .drop-item .remove-field {
            border: none;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 999px;
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .drop-item .remove-field:hover {
            background: #fca5a5;
            color: #7f1d1d;
        }

        .grid-empty-hint {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-weight: 600;
            pointer-events: none;
        }

        .drag-ghost {
            opacity: 0.6;
            transform: scale(0.98);
        }

        .card-hero {
            background: linear-gradient(120deg, #2563eb, #7c3aed);
            color: #fff;
            border-radius: 1.25rem;
            padding: 1.5rem;
            box-shadow: 0 18px 35px rgba(37, 99, 235, 0.35);
        }

        .card-hero h3 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .card-hero p {
            margin: 0;
            opacity: 0.88;
        }
    </style>
</head>

<body>

<div class="app-wrapper">
    <!-- app loader -->
    <?php include('../layout/app-loader.php') ?>

    <?php include('../layout/sidebar.php'); ?>

    <div class="app-content">
        <!-- header -->
        <?php include('../layout/header.php'); ?>

        <!-- main section -->
        <main>
            <div class="container-fluid builder-wrapper">
                <!-- Breadcrumb start -->
                <div class="row m-1">
                    <div class="col-12 ">
                        <h5>Drag & Drop Form Builder</h5>
                        <ul class="app-line-breadcrumbs mb-3">
                            <li class="">
                                <a href="#" class="f-s-14 f-w-500">
                                        <span>
                                            <i class="ph-duotone  ph-table f-s-16"></i> Tablas
                                        </span>
                                </a>
                            </li>
                            <li class="active">
                                <a href="#" class="f-s-14 f-w-500">Diseño Drag & Drop</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb end -->

                <div class="card card-hero">
                    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
                        <div>
                            <h3 class="mb-1">Arrastra campos y arma tu formulario</h3>
                            <p class="f-s-16">Campos verticales a la izquierda, tablero de 4 columnas a la derecha. Totalmente responsivo.</p>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <div class="badge text-bg-light text-primary px-3 py-2">Soporte Touch</div>
                            <div class="badge text-bg-light text-white px-3 py-2" style="color:#1d4ed8!important; background: #eef2ff!important;">Reordenable</div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 align-items-stretch">
                    <div class="col-12 col-lg-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-1">Campos disponibles</h5>
                                <p class="mb-0 text-secondary">Arrastra desde aquí. Se clonan para que puedas usar el mismo campo varias veces.</p>
                            </div>
                            <div class="card-body">
                                <div class="vstack gap-2" id="availableFields">
                                    <div class="field-chip" data-field="DNI">
                                        <div>
                                            <div class="label">DNI</div>
                                            <div class="hint">Documento nacional</div>
                                        </div>
                                        <i class="ti ti-grip-vertical text-secondary"></i>
                                    </div>
                                    <div class="field-chip" data-field="Nombre completo">
                                        <div>
                                            <div class="label">Nombre</div>
                                            <div class="hint">Nombre y apellidos</div>
                                        </div>
                                        <i class="ti ti-grip-vertical text-secondary"></i>
                                    </div>
                                    <div class="field-chip" data-field="Teléfono">
                                        <div>
                                            <div class="label">Teléfono</div>
                                            <div class="hint">Celular o fijo</div>
                                        </div>
                                        <i class="ti ti-grip-vertical text-secondary"></i>
                                    </div>
                                    <div class="field-chip" data-field="Correo electrónico">
                                        <div>
                                            <div class="label">Correo</div>
                                            <div class="hint">Ej. usuario@dominio.com</div>
                                        </div>
                                        <i class="ti ti-grip-vertical text-secondary"></i>
                                    </div>
                                    <div class="field-chip" data-field="Dirección">
                                        <div>
                                            <div class="label">Dirección</div>
                                            <div class="hint">Calle, número, ciudad</div>
                                        </div>
                                        <i class="ti ti-grip-vertical text-secondary"></i>
                                    </div>
                                    <div class="field-chip" data-field="Fecha de nacimiento">
                                        <div>
                                            <div class="label">Fecha de nacimiento</div>
                                            <div class="hint">dd/mm/aaaa</div>
                                        </div>
                                        <i class="ti ti-grip-vertical text-secondary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-8">
                        <div class="card h-100">
                            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <h5 class="mb-1">Lienzo de 4 columnas</h5>
                                    <p class="mb-0 text-secondary">Suelta los campos. Puedes reorganizarlos, duplicarlos o eliminarlos.</p>
                                </div>
                                <span class="badge text-bg-primary px-3 py-2">Responsive</span>
                            </div>
                            <div class="card-body">
                                <div class="drop-grid" id="formGrid">
                                    <div class="grid-empty-hint" id="gridHint">Arrastra y suelta campos aquí</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>



    <!-- footer -->
    <?php include('../layout/footer.php'); ?>
</div>

<!--customizer-->
<div id="customizer"></div>



<!-- Javascript -->
<?php include('../layout/script.php'); ?>
<script src="../assets/vendor/sortable/Sortable.min.js"></script>
<script>
    (function () {
        const availableFields = document.getElementById('availableFields');
        const formGrid = document.getElementById('formGrid');
        const gridHint = document.getElementById('gridHint');

        const toggleHint = () => {
            const hasItems = formGrid.querySelectorAll('.drop-item').length > 0;
            gridHint.style.display = hasItems ? 'none' : 'flex';
        };

        const addRemoveButton = (element) => {
            if (element.querySelector('.remove-field')) return;
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'remove-field';
            removeBtn.innerText = '×';
            removeBtn.title = 'Eliminar campo';
            element.appendChild(removeBtn);
        };

        Sortable.create(availableFields, {
            group: {
                name: 'form-fields',
                pull: 'clone',
                put: false
            },
            animation: 150,
            sort: false,
            ghostClass: 'drag-ghost'
        });

        Sortable.create(formGrid, {
            group: {
                name: 'form-fields'
            },
            animation: 180,
            ghostClass: 'drag-ghost',
            onAdd: (evt) => {
                const el = evt.item;
                el.classList.remove('field-chip');
                el.classList.add('drop-item');
                addRemoveButton(el);
                toggleHint();
            },
            onRemove: toggleHint,
            onUpdate: toggleHint
        });

        formGrid.addEventListener('click', (event) => {
            const target = event.target;
            if (target.classList.contains('remove-field')) {
                const parent = target.closest('.drop-item');
                parent?.remove();
                toggleHint();
            }
        });

        toggleHint();
    })();
</script>

</body>
</html>
