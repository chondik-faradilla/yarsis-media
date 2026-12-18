/**
 * YARSIS emblem in 3D (Pesan Ketua medallion).
 * Procedural Three.js reconstruction of assets/brand/emblem.png: the kufic
 * calligraphy and the four gold star points are traced outlines, extruded
 * into a relief. Loads three.js lazily only when the medallion nears view;
 * without WebGL (or on failure) the flat emblem image stays in place.
 */
(function () {
	'use strict';
	var host = document.querySelector('[data-emblem-3d]');
	if (!host || !('IntersectionObserver' in window)) return;

	var SHAPES = {"letters":[[[0.5957,-0.6074],[0.5977,-0.7051],[0.6992,-0.7031],[0.6992,-0.6055]],[[0.4355,-0.6055],[0.4355,-0.7031],[0.5371,-0.7012],[0.5332,-0.6035]],[[-0.3691,-0.6035],[-0.373,-0.7012],[-0.2715,-0.7051],[-0.2676,-0.6074]],[[-0.5332,-0.6055],[-0.5312,-0.7051],[-0.4297,-0.7012],[-0.4297,-0.6055]],[[-0.5312,-0.1211],[-0.5332,-0.5449],[-0.2715,-0.5469],[-0.2676,-0.125],[-0.2734,-0.1191],[-0.3652,-0.1191],[-0.373,-0.127],[-0.373,-0.4355],[-0.3789,-0.4434],[-0.4219,-0.4434],[-0.4297,-0.4355],[-0.4297,-0.125],[-0.4336,-0.1191]],[[0.3691,0.5352],[0.2773,0.5352],[0.2715,0.5293],[0.2715,-0.582],[0.2617,-0.5918],[-0.0488,-0.5918],[-0.0527,-0.6992],[-0.0469,-0.7051],[0.375,-0.7012],[0.375,0.5293]],[[0.2754,0.7012],[0.2754,0.5977],[0.4258,0.5977],[0.4355,0.5898],[0.4336,-0.543],[0.6973,-0.5469],[0.6992,0.6992],[0.5957,0.6992],[0.5957,-0.4336],[0.5879,-0.4434],[0.5449,-0.4434],[0.5371,-0.4355],[0.5371,0.6953],[0.5332,0.7012]],[[0.2129,0.7012],[0.1113,0.6973],[0.1113,-0.4258],[0.1055,-0.4316],[0.0605,-0.4316],[0.0547,-0.4258],[0.0547,0.6973],[-0.0488,0.7012],[-0.0527,0.6934],[-0.0508,-0.1797],[-0.0527,-0.4258],[-0.0586,-0.4316],[-0.1055,-0.4316],[-0.1113,-0.4238],[-0.1094,0.6934],[-0.1133,0.7012],[-0.209,0.7012],[-0.2129,0.6934],[-0.209,-0.7051],[-0.1094,-0.7012],[-0.1055,-0.5371],[0.2148,-0.5332]],[[-0.2715,0.7012],[-0.3691,0.7012],[-0.373,0.6953],[-0.3711,0.0566],[-0.3809,0.0469],[-0.4219,0.0469],[-0.4297,0.0547],[-0.4297,0.6973],[-0.5312,0.7012],[-0.5352,0.6953],[-0.5332,0.0586],[-0.543,0.0469],[-0.5859,0.0469],[-0.5957,0.0547],[-0.5957,0.6992],[-0.6953,0.7012],[-0.6992,0.6953],[-0.6953,-0.7051],[-0.5977,-0.7051],[-0.5938,-0.6992],[-0.5938,-0.0605],[-0.5859,-0.0547],[-0.2676,-0.0508]]],"points":[[[-0.2266,-0.7617],[0.0,-0.9922],[0.2305,-0.7656]],[[0.7637,0.2266],[0.7637,-0.2266],[0.7715,-0.2266],[0.9902,-0.0059],[0.9902,0.0039]],[[-0.7637,0.2285],[-0.9863,0.0059],[-0.9883,-0.0039],[-0.7578,-0.2285],[-0.7578,0.2285]],[[-0.2266,0.7656],[-0.2266,0.7598],[0.2305,0.7598],[0.0039,0.9922]]]};
	var THREE_URL = 'https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.min.js';
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function hasWebGL() {
		try {
			var c = document.createElement('canvas');
			return !!(window.WebGLRenderingContext && (c.getContext('webgl2') || c.getContext('webgl')));
		} catch (e) { return false; }
	}
	if (!hasWebGL()) return;

	var started = false;
	var io = new IntersectionObserver(function (entries) {
		if (entries[0].isIntersecting && !started) {
			started = true;
			io.disconnect();
			import(THREE_URL).then(build).catch(function () { /* keep flat fallback */ });
		}
	}, { rootMargin: '300px 0px' });
	io.observe(host);

	// Vertical gradient sampled from the emblem artwork (top -> bottom).
	var STOPS = [[0.72, 0x7bc023], [0.4, 0x59aa21], [0.05, 0x31941f], [-0.3, 0x167b1b], [-0.72, 0x096719]];

	function build(THREE) {
		var canvas = document.createElement('canvas');
		canvas.className = 'emblem3d__canvas';
		host.appendChild(canvas);

		var renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true, powerPreference: 'low-power' });
		renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
		renderer.outputColorSpace = THREE.SRGBColorSpace;
		renderer.toneMapping = THREE.ACESFilmicToneMapping;
		renderer.toneMappingExposure = 1.05;

		var scene = new THREE.Scene();
		var camera = new THREE.PerspectiveCamera(28, 1, 0.1, 50);
		camera.position.set(0, 0, 5.4);

		// Small studio environment so the gold reads as metal, not paint.
		var envScene = new THREE.Scene();
		envScene.add(new THREE.Mesh(new THREE.SphereGeometry(10, 24, 12), new THREE.MeshBasicMaterial({ color: 0x245a44, side: THREE.BackSide })));
		[[ -4, 5, 4, 0xfff1d0, 9 ], [ 5, 2, 3, 0xffffff, 5 ], [ 0, -5, 3, 0xffe7b0, 3 ], [ 0, 0, 6, 0xffffff, 2.5 ]].forEach(function (l) {
			var p = new THREE.Mesh(new THREE.PlaneGeometry(4, 4), new THREE.MeshBasicMaterial({ color: new THREE.Color(l[3]).multiplyScalar(l[4]), side: THREE.DoubleSide }));
			p.position.set(l[0], l[1], l[2]); p.lookAt(0, 0, 0); envScene.add(p);
		});
		var pmrem = new THREE.PMREMGenerator(renderer);
		scene.environment = pmrem.fromScene(envScene, 0.04).texture;
		pmrem.dispose();

		var key = new THREE.DirectionalLight(0xfff4dc, 2.2); key.position.set(-2.5, 3, 4); scene.add(key);
		var rim = new THREE.DirectionalLight(0xe9d7a6, 1.4); rim.position.set(3, -1, -2); scene.add(rim);
		scene.add(new THREE.AmbientLight(0x2c5e48, 0.6));

		function toShape(pts) {
			var s = new THREE.Shape();
			pts.forEach(function (p, i) { if (i) s.lineTo(p[0], p[1]); else s.moveTo(p[0], p[1]); });
			s.closePath();
			return s;
		}

		var emblem = new THREE.Group();
		scene.add(emblem);

		// Calligraphy: one extrusion per stroke so the intro can stagger them.
		var letterMat = new THREE.MeshPhysicalMaterial({ vertexColors: true, roughness: 0.34, metalness: 0.05, clearcoat: 0.45, clearcoatRoughness: 0.22 });
		var tmp = new THREE.Color(), c0 = new THREE.Color(), c1 = new THREE.Color();
		function gradient(y) {
			for (var i = 0; i < STOPS.length - 1; i++) {
				var a = STOPS[i], b = STOPS[i + 1];
				if (y >= b[0] || i === STOPS.length - 2) {
					var t = Math.min(1, Math.max(0, (a[0] - y) / (a[0] - b[0])));
					return tmp.copy(c0.setHex(a[1])).lerp(c1.setHex(b[1]), t);
				}
			}
			return tmp.setHex(STOPS[0][1]);
		}
		var depth = 0.1;
		var letters = SHAPES.letters.map(function (pts, i) {
			var g = new THREE.ExtrudeGeometry(toShape(pts), { depth: depth, bevelEnabled: true, bevelThickness: 0.014, bevelSize: 0.01, bevelSegments: 2, curveSegments: 1 });
			g.translate(0, 0, -depth / 2);
			var pos = g.attributes.position, nor = g.attributes.normal, col = new Float32Array(pos.count * 3);
			for (var v = 0; v < pos.count; v++) {
				gradient(pos.getY(v));
				var side = 1 - Math.abs(nor.getZ(v)); // walls run darker
				tmp.multiplyScalar(1 - side * 0.5);
				col[v * 3] = tmp.r; col[v * 3 + 1] = tmp.g; col[v * 3 + 2] = tmp.b;
			}
			g.setAttribute('color', new THREE.BufferAttribute(col, 3));
			var m = new THREE.Mesh(g, letterMat);
			m.userData.delay = i * 0.07;
			emblem.add(m);
			return m;
		});

		// Gold star points: chamfered so each catches a lit and a shaded facet.
		var goldMat = new THREE.MeshStandardMaterial({ color: 0xe8c547, metalness: 0.9, roughness: 0.3, envMapIntensity: 1.6 });
		var points = SHAPES.points.map(function (pts, i) {
			var s = toShape(pts);
			var cx = 0, cy = 0; pts.forEach(function (p) { cx += p[0]; cy += p[1]; }); cx /= pts.length; cy /= pts.length;
			var g = new THREE.ExtrudeGeometry(s, { depth: 0.04, bevelEnabled: true, bevelThickness: 0.06, bevelSize: 0.03, bevelSegments: 1, curveSegments: 1 });
			g.translate(-cx, -cy, -0.02);
			var m = new THREE.Mesh(g, goldMat);
			m.position.set(cx, cy, -0.06);
			m.userData.home = new THREE.Vector3(cx, cy, -0.06);
			m.userData.delay = 0.35 + i * 0.08;
			emblem.add(m);
			return m;
		});

		var size = function () {
			var w = host.clientWidth, h = host.clientHeight;
			if (!w || !h) return;
			renderer.setSize(w, h, false);
			camera.aspect = w / h;
			camera.updateProjectionMatrix();
		};
		size();
		if ('ResizeObserver' in window) new ResizeObserver(size).observe(host);

		// Pointer tilt (desktop) toward the cursor, eased.
		var target = { x: 0, y: 0 }, tilt = { x: 0, y: 0 };
		host.addEventListener('pointermove', function (e) {
			var r = host.getBoundingClientRect();
			target.y = ((e.clientX - r.left) / r.width - 0.5) * 0.5;
			target.x = ((e.clientY - r.top) / r.height - 0.5) * 0.35;
		});
		host.addEventListener('pointerleave', function () { target.x = target.y = 0; });

		var easeOut = function (t) { return 1 - Math.pow(2, -10 * Math.min(1, Math.max(0, t))); };
		var clock = new THREE.Clock(), introT = reduce ? 10 : 0, visible = true, raf = 0;

		function frame() {
			var dt = Math.min(clock.getDelta(), 0.05), t = clock.elapsedTime;
			introT += dt;
			letters.forEach(function (m) {
				var k = easeOut((introT - m.userData.delay) / 1.1);
				m.position.z = (1 - k) * -1.4;
				m.scale.setScalar(0.6 + 0.4 * k);
			});
			points.forEach(function (m) {
				var k = easeOut((introT - m.userData.delay) / 1.2), h = m.userData.home;
				m.position.set(h.x * (1.6 - 0.6 * k), h.y * (1.6 - 0.6 * k), h.z);
				m.rotation.z = (1 - k) * 1.2;
				m.scale.setScalar(k);
			});
			tilt.x += (target.x - tilt.x) * 0.06;
			tilt.y += (target.y - tilt.y) * 0.06;
			var sway = reduce ? 0 : Math.sin(t * 0.45) * 0.24;
			emblem.rotation.set(tilt.x + (reduce ? 0.08 : Math.sin(t * 0.3) * 0.06), sway + tilt.y - (reduce ? 0.22 : 0), 0);
			emblem.position.y = reduce ? 0 : Math.sin(t * 0.8) * 0.04;
			renderer.render(scene, camera);
			if (!reduce && visible) raf = requestAnimationFrame(frame);
		}

		new IntersectionObserver(function (en) {
			visible = en[0].isIntersecting;
			if (visible && !reduce) { cancelAnimationFrame(raf); clock.getDelta(); raf = requestAnimationFrame(frame); }
		}).observe(host);

		frame();
		host.classList.add('is-3d');
	}
})();
