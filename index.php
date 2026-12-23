<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <title>Note</title>
</head>

<body>
    <!-- <div class="background">
        <video autoplay muted loop playsinline>
            <source src="./img/bg/main.mp4" />
        </video>
    </div> -->

    <nav class="show">
        <button class="tittle"><i class="bi bi-ubuntu"></i> MindMap</button>
        <ul>
            <li><a href="account"><i class="bi bi-person-fill"></i><span>account</span></a></li>
            <li><a href="./pages/theme.php"><i class="bi bi-palette-fill"></i><span>color pallate</span></a></li>
            <li><a href="grid"><i class="bi bi-grid-3x3"></i><span>grid</span></a></li>
            <li><a href="connection"><i class="bi bi-share"></i><span>connection</span></a></li>
            <li><a href="data-backup"><i class="bi bi-database-fill"></i><span>data & backup</span></a></li>
            <li><a href="settings"><i class="bi bi-gear-fill"></i><span>settings</span></a></li>
        </ul>
    </nav>

    <main>


        <!-- buat catetan -->
        <form action="./actions/addNote.php" method="POST">
            <div class="wrapper">
                <div class="container">
                    <div class="container-inner">
                        <input type="text" name="nama" id="nama" class="input" placeholder="Judul">
                    </div>
                </div>

                <textarea name="isi" id="isi" class="input isi" placeholder="Buat Catatan"></textarea>
            </div>
        </form>

        <!-- hasil catetan -->
        <div class="workspace">
            <div class="main">

                <div id="linelayers"></div>

            </div>
        </div>

        <div class="btn">
            <button id="center"><i class="bi bi-fullscreen-exit"></i></button>
            <button id="addConek"><i class="bi bi-node-plus"></i></button>
            <h2 style="color: #a9a9a9;">|</h2>
            <button id="zoom_in"><i class="bi bi-zoom-in"></i></button>
            <form id="zoom_level">
                <div class="input-persen">
                    <input type="number" id="zoom_value" name="zoom_value" min="0" max="200" placeholder="0">
                    <span>%</span>
                </div>
            </form>
            <button id="zoom_out"><i class="bi bi-zoom-out"></i></button>
        </div>

        <form id="formConnection" class="" method="POST" action="./actions/addConnection.php">
            <div>
                <h1>Add Connection</h1>
                <h2>Select to connect</h2>
            </div>
            <div>
                <span id="source_display">
                    <div class="inner">
                        <h2 id="inner_text"></h2>
                        <input type="number" name="connectionSourceId" id="connectionSourceId" class="hidden">
                    </div>
                    <div class="outer">Source</div>
                </span>
                <span style="background: none; border: none;">
                    <i class="bi bi-arrow-right-short"></i>
                </span>
                <span id="target_display">
                    <div class="inner">
                        <h2 id="inner_text"></h2>
                        <input type="number" name="connectionTargetId" id="connectionTargetId" class="hidden">
                    </div>
                    <div class="outer">Target</div>
                </span>
            </div>
            <button>Add Connection</button>
        </form>

        <?php if (isset($_SESSION['pesan'])) : ?>
            <div class="connectionMSG">
                <div class="alert <?= $_SESSION['pesan']['tipe']; ?>">
                    <i class="bi bi-x-circle"></i><?= $_SESSION['pesan']['teks']; ?>
                </div>
            </div>
            <?php unset($_SESSION['pesan']); ?>
        <?php endif; ?>

        <!-- <input type="color" id="bgColor" value="#ffffff"> -->
    </main>

    <script>
        document.querySelector('.tittle').addEventListener('click', function() {
            document.querySelector('nav').classList.toggle('show')
        })

        const form = document.querySelector('form');

        form.addEventListener('focusout', function() {
            setTimeout(() => {
                if (!form.contains(document.activeElement)) {
                    const judul = form.querySelector('#nama').value.trim();
                    const isi = form.querySelector('#isi').value.trim();

                    if (judul !== '' || isi !== '') {
                        form.submit();
                    }
                }
            }, 10);
        });

        // drag canvas
        let isPanning = false;
        let panX = 0;
        let panY = 0;
        let startX = 0;
        let startY = 0;

        let zoom = 1;

        const zoom_in = document.getElementById('zoom_in')
        const zoom_out = document.getElementById('zoom_out')
        const zoom_level = document.getElementById('zoom_level')
        const zoom_value = document.getElementById('zoom_value')
        const center = document.getElementById('center')

        zoom_value.value = zoom * 100

        zoom_in.addEventListener('click', function() {
            if (zoom < 2) {
                zoom += 0.2

                main.style.transform = `scale(${zoom})  translate(${panX}px,${panY}px)`

                zoom_value.value = Number((zoom * 100).toFixed(2))
            }
        })

        zoom_out.addEventListener('click', function() {
            if (zoom > 0.3) { // Mencegah ukuran menjadi 0 atau terbalik (negatif)
                zoom -= 0.2;
                main.style.transform = `scale(${zoom})  translate(${panX}px,${panY}px)`;

                zoom_value.value = Number((zoom * 100).toFixed(2))
            }
        });

        zoom_level.addEventListener('submit', function() {
            event.preventDefault();

            currentZoom = zoom_value.value / 100
            zoom = currentZoom
            main.style.transform = `scale(${zoom})  translate(${panX}px,${panY}px)`;

            console.log(currentZoom)
        })

        center.addEventListener('click', function() {
            zoom = 1;
            panX = 0;
            panY = 0;

            main.style.transform = `scale(${zoom})  translate(${panX}px,${panY}px)`;
            zoom_value.value = Number((zoom * 100).toFixed(2))
        });



        const workspace = document.querySelector('.workspace');
        const main = document.querySelector('.main');

        workspace.addEventListener('pointerdown', (e) => {
            if (e.target.closest('.folder')) return;

            isPanning = true;

            startX = e.clientX - panX;
            startY = e.clientY - panY;

            workspace.setPointerCapture(e.pointerId);
        });

        workspace.addEventListener('pointermove', (e) => {
            if (!isPanning) return;

            panX = e.clientX - startX;
            panY = e.clientY - startY;

            main.style.transform = `scale(${zoom}) translate(${panX}px,${panY}px)`
        });

        workspace.addEventListener('pointerup', () => {
            isPanning = false;
        });

        workspace.addEventListener('pointercancel', () => {
            isPanning = false;
        });


        window.addEventListener('resize', () => {
            const folder = document.querySelectorAll('.folder')

            connections.forEach(connection => {
                if (connection.source === folder) {
                    connection.dot.source_x = folder.offsetLeft;
                    connection.dot.source_y = folder.offsetTop;
                }

                if (connection.target === folder) {
                    connection.dot.target_x = folder.offsetLeft;
                    connection.dot.target_y = folder.offsetTop;
                }

                if (
                    connection.source === folder ||
                    connection.target === folder
                ) {
                    updateConnection(
                        connection.source,
                        connection.target,
                        connection.dot,
                        connection.circle,
                        connection.circle2,
                        connection.path,
                        connection.animateMotion,
                        connection.tails
                    );
                }
            });
        })

        let connections = [];

        // folder / note
        async function loadNotes() {
            let notes = [];

            fetch('api/note.php')
                .then(response => response.json())
                .then(data => {
                    // generate folder
                    main.querySelectorAll('.folder').forEach(el => el.remove());
                    const notes = data.notes;
                    const defaultIcon = data.defaultIcon
                    notes.forEach(note => {
                        const folder = document.createElement('div')
                        folder.classList.add('folder')
                        folder.style.left = `${note.position_x}px`;
                        folder.style.top = `${note.position_y}px`;
                        folder.dataset.noteId = note.id

                        let tittle = document.createElement('h1')
                        if (note.nama == '') {
                            tittle.textContent = "Catatan"
                            folder.dataset.noteName = "Catatan"
                        } else {
                            tittle.textContent = note.nama
                            folder.dataset.noteName = note.nama
                        }

                        const svgContainer = document.createElement('div')
                        svgContainer.classList.add('icon')

                        const icon = note.icon_path ?? defaultIcon.path;

                        fetch(icon)
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error("SVG tidak ditemukan")
                                }

                                return response.text();
                            })
                            .then(svg => {
                                svgContainer.innerHTML = svg;
                            }).catch(error => console.error(error))

                        folder.appendChild(tittle)
                        folder.appendChild(svgContainer)
                        main.appendChild(folder)

                        // Draging
                        let dragging = false;
                        let startX, startY;
                        let startLeft, startTop;

                        folder.addEventListener('pointerdown', (e) => {
                            dragging = true;

                            folder.classList.add('isdragging')

                            startX = e.clientX;
                            startY = e.clientY;

                            startLeft = folder.offsetLeft;
                            startTop = folder.offsetTop;

                            folder.setPointerCapture(e.pointerId);
                        });

                        folder.addEventListener('pointermove', (e) => {
                            if (!dragging) return;

                            const moveX = e.clientX - startX;
                            const moveY = e.clientY - startY;

                            folder.style.left = (startLeft + moveX) + 'px';
                            folder.style.top = (startTop + moveY) + 'px';

                            connections.forEach(connection => {
                                if (connection.source === folder) {
                                    connection.dot.source_x = folder.offsetLeft;
                                    connection.dot.source_y = folder.offsetTop;
                                }

                                if (connection.target === folder) {
                                    connection.dot.target_x = folder.offsetLeft;
                                    connection.dot.target_y = folder.offsetTop;
                                }

                                if (
                                    connection.source === folder ||
                                    connection.target === folder
                                ) {
                                    updateConnection(
                                        connection.source,
                                        connection.target,
                                        connection.dot,
                                        connection.circle,
                                        connection.circle2,
                                        connection.path,
                                        connection.animateMotion,
                                        connection.tails
                                    );
                                }
                            });
                        });

                        folder.addEventListener('pointerup', (e) => {
                            dragging = false;

                            folder.classList.remove('isdragging')

                            let id = folder.dataset.noteId;
                            let x = folder.offsetLeft;
                            let y = folder.offsetTop;

                            fetch('./actions/updatePosition.php', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        id: id,
                                        x: x,
                                        y: y
                                    })
                                })
                                .then(response => response.text())
                                .then(result => console.log(result))
                                .catch(error => console.error(error));
                        });

                        folder.addEventListener('pointercancel', () => {
                            dragging = false;

                            console.log("pointer cancelled");
                        });
                    });

                });
        }

        loadNotes();

        async function loadMap() {
            fetch('./api/map.php')
                .then(response => response.json())
                .then(data => {
                    data.forEach(dot => {

                        function acakRentangPath() {
                            let random = Math.floor(Math.random() * (10 - 5 + 1)) + 5;
                            return random;
                        }

                        const hasil = acakRentangPath();

                        function acakRentangDot() {
                            let random = Math.floor(Math.random() * (8 - 2 + 1)) + 2;
                            return random
                        }

                        const hasilDot = acakRentangDot();

                        console.log(hasilDot)

                        // DOM DOT & Path
                        const svgNS = "http://www.w3.org/2000/svg"
                        let svg = document.createElementNS(svgNS, 'svg')
                        svg.id = "svg"
                        linelayers.appendChild(svg)

                        let circle = document.createElementNS(svgNS, 'circle')
                        circle.classList = 'circle';
                        svg.appendChild(circle);

                        let circle2 = document.createElementNS(svgNS, 'circle')
                        circle2.classList = 'circle';
                        svg.appendChild(circle2);

                        let path = document.createElementNS(svgNS, 'path')
                        path.classList = 'path';
                        path.style.animation = "path 5s linear infinite";
                        path.style.animationDelay = `${hasil}s`
                        svg.appendChild(path);

                        let meme = document.createElementNS(svgNS, 'circle')
                        meme.classList.add('meme')
                        meme.setAttributeNS(null, "r", "8");
                        svg.appendChild(meme);

                        let animateMotion = document.createElementNS(svgNS, 'animateMotion');
                        animateMotion.classList.add('animete');
                        animateMotion.setAttributeNS(null, "dur", `${hasilDot}s`);
                        animateMotion.setAttributeNS(null, "repeatCount", "indefinite");

                        meme.appendChild(animateMotion);

                        let tails = [];

                        let delaytail1 = (hasilDot * 0.09).toFixed(2)
                        let delaytail2 = (hasilDot * 0.18).toFixed(2)
                        let delaytail3 = (hasilDot * 0.27).toFixed(2)

                        console.log(delaytail1)
                        console.log(delaytail2)
                        console.log(delaytail3)

                        tails.push(createTail("", `${delaytail1}`, `${hasilDot}`, 7.5, 0.7));
                        tails.push(createTail("", `${delaytail2}`, `${hasilDot}`, 7, 0.6));
                        tails.push(createTail("", `${delaytail3}`, `${hasilDot}`, 6, 0.5));

                        function createTail(pathData, delay, dur, radius, opacity) {
                            let tail = document.createElementNS(svgNS, 'circle');
                            tail.classList.add('tail')

                            tail.setAttribute("r", radius);
                            tail.setAttribute("opacity", opacity);

                            let motion = document.createElementNS(svgNS, 'animateMotion');

                            motion.setAttribute("dur", hasilDot);
                            motion.setAttribute("begin", delay);
                            motion.setAttribute("repeatCount", "indefinite");
                            motion.setAttribute("path", pathData);

                            tail.appendChild(motion);
                            svg.appendChild(tail);

                            return motion;
                        }


                        let sourceFolder = document.querySelector(`.folder[data-note-id="${dot.source_id}"]`);
                        let targetFolder = document.querySelector(`.folder[data-note-id="${dot.target_id}"]`);

                        connections.push({
                            source: sourceFolder,
                            target: targetFolder,
                            dot: dot,
                            circle: circle,
                            circle2: circle2,
                            path: path,
                            animateMotion: animateMotion,
                            tails: tails
                        });

                        updateConnection(sourceFolder, targetFolder, dot, circle, circle2, path, animateMotion, tails)
                    })
                })
        }

        loadMap()

        function updateConnection(source, target, dot, circle, circle2, path, animateMotion, tails) {

            if (!source || !target) {
                console.log("Folder tidak ditemukan");
                return;
            }

            let sourceFolder = source.getBoundingClientRect()
            let targetFolder = target.getBoundingClientRect()

            let circle_cx = Number(dot.source_x) + (sourceFolder.width / 2);
            let circle_cy = Number(dot.source_y) + (sourceFolder.height / 2)
            let circle_cx2 = Number(dot.target_x) + (targetFolder.width / 2)
            let circle_cy2 = Number(dot.target_y) + (targetFolder.height / 2)


            circle.setAttribute('cx', circle_cx)
            circle.setAttribute('cy', circle_cy)

            circle2.setAttribute('cx', circle_cx2)
            circle2.setAttribute('cy', circle_cy2)

            // path
            let distaneX = circle_cx2 - circle_cx
            let curve = distaneX * 0.4

            let pathC1x = circle_cx + curve
            let pathC1y = circle_cy
            let pathC2x = circle_cx2 - curve
            let pathC2y = circle_cy2
            path.setAttribute('d', `M ${circle_cx} ${circle_cy} C ${pathC1x} ${pathC1y}, ${pathC2x} ${pathC2y}, ${circle_cx2} ${circle_cy2}`)
            animateMotion.setAttribute('path', `M ${circle_cx} ${circle_cy} C ${pathC1x} ${pathC1y}, ${pathC2x} ${pathC2y}, ${circle_cx2} ${circle_cy2}`)

            tails.forEach(tail => {
                tail.setAttribute("path", `M ${circle_cx} ${circle_cy} C ${pathC1x} ${pathC1y}, ${pathC2x} ${pathC2y}, ${circle_cx2} ${circle_cy2}`)
            })

        }

        const conek = document.getElementById('addConek')
        let formConnect = document.getElementById('formConnection')
        let folders = document.querySelectorAll('.folder')

        let source_display = document.querySelector('#source_display .inner #inner_text')
        let target_display = document.querySelector('#target_display .inner #inner_text')

        let sourceId = null;
        let targetId = null;

        conek.addEventListener('click', function() {
            formConnect.classList.toggle('show')

            source_display.textContent = ''
            target_display.textContent = ''

            document.querySelectorAll('.folder').forEach(f => {
                f.classList.remove('source', 'target');
            });
        })

        document.addEventListener('click', function(e) {
            // Cek apakah yang diklik adalah elemen .folder (atau elemen di dalamnya)
            const folder = e.target.closest('.folder');

            // Jika yang diklik bukan folder, atau form sedang tertutup, hentikan
            if (!folder || !formConnect.classList.contains('show')) return;

            let source_name = null
            let target_name = null

            const sourceFolder = document.querySelector('.source');
            const targetFolder = document.querySelector('.target');

            if (!sourceFolder) {
                folder.classList.add('source');
                sourceId = folder.dataset.noteId;
                source_display.textContent = folder.dataset.noteName
                document.getElementById('connectionSourceId').value = folder.dataset.noteId
            } else if (!targetFolder && folder !== sourceFolder) {
                folder.classList.add('target');
                targetId = folder.dataset.noteId;
                target_display.textContent = folder.dataset.noteName
                document.getElementById('connectionTargetId').value = folder.dataset.noteId
            } else {
                alert('Sudeh');
                console.log('Source:', sourceId);
                console.log('Target:', targetId);
            }

        })

        // folders.forEach(folder => {
        //     folder.addEventListener('click', () => {
        //         if (!formConnect.classList.contains('show')) return

        //         let sourceFolder = document.querySelector('.source')
        //         let targetFolder = document.querySelector('.target')

        //         if (!sourceFolder) {
        //             folder.classList.add('source')
        //             sourceId = folder.dataset.noteId
        //         } else if (!targetFolder) {
        //             folder.classList.add('target')
        //             targetId = folder.dataset.noteId
        //         } else {
        //             alert('Sudeh')
        //             console.log(sourceId)
        //             console.log(targetId)
        //         }
        //     })
        // })

        const picker = document.getElementById("bgColor");

        // picker.addEventListener("input", function() {
        //     document.querySelector(".background").style.background =
        //         this.value;
        // });
    </script>
</body>

</html>