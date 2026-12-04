/**
 * Aurelia Vault v2 — Real-Time 3D Hero Card Showcase (Three.js)
 */
(function () {
  "use strict";

  const mount = document.getElementById("hero3dCardCanvas");
  if (!mount || typeof THREE === "undefined") return;

  const scene = new THREE.Scene();
  const width = mount.clientWidth || 640;
  const height = mount.clientHeight || 490;

  const camera = new THREE.PerspectiveCamera(38, width / height, 0.1, 100);
  camera.position.set(0, 0.2, 6.2);

  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
  renderer.setSize(width, height);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.25;
  mount.appendChild(renderer.domElement);

  const controls = new THREE.OrbitControls(camera, renderer.domElement);
  controls.enableDamping = true;
  controls.enableZoom = false;

  // Lighting
  scene.add(new THREE.AmbientLight(0xffffff, 0.6));
  const keyLight = new THREE.DirectionalLight(0xfff4dc, 1.9);
  keyLight.position.set(4, 5, 6);
  scene.add(keyLight);

  const rimLight = new THREE.DirectionalLight(0x93c5fd, 1.1);
  rimLight.position.set(-5, -3, -5);
  scene.add(rimLight);

  // Canvas Texture Generator for Hero Card
  const canvas = document.createElement("canvas");
  canvas.width = 1024;
  canvas.height = 640;
  const ctx = canvas.getContext("2d");
  const tex = new THREE.CanvasTexture(canvas);
  tex.anisotropy = 8;

  function paintHeroCard(baseColor, foilColor) {
    ctx.fillStyle = baseColor;
    ctx.fillRect(0, 0, 1024, 640);

    ctx.strokeStyle = "rgba(255,255,255,0.04)";
    ctx.lineWidth = 1;
    for (let y = 0; y < 640; y += 3) {
      ctx.beginPath();
      ctx.moveTo(0, y);
      ctx.lineTo(1024, y);
      ctx.stroke();
    }

    ctx.strokeStyle = foilColor;
    ctx.lineWidth = 3;
    ctx.strokeRect(28, 28, 968, 584);
    ctx.lineWidth = 1;
    ctx.strokeRect(38, 38, 948, 564);

    ctx.fillStyle = foilColor;
    ctx.font = "bold 38px Georgia, serif";
    ctx.fillText("AURELIA VAULT", 74, 108);

    ctx.font = "600 20px sans-serif";
    ctx.fillText("ZÜRICH • GENEVA • PRIVATE EDITION", 74, 142);

    // Contactless NFC Icon
    ctx.strokeStyle = foilColor;
    ctx.lineWidth = 4;
    for (let r = 14; r <= 38; r += 12) {
      ctx.beginPath();
      ctx.arc(900, 105, r, -Math.PI / 4, Math.PI / 4);
      ctx.stroke();
    }

    // Gold EMV Chip
    const chipGrad = ctx.createLinearGradient(80, 220, 195, 310);
    chipGrad.addColorStop(0, "#fef08a");
    chipGrad.addColorStop(0.5, "#ca8a04");
    chipGrad.addColorStop(1, "#facc15");
    ctx.fillStyle = chipGrad;
    ctx.beginPath();
    ctx.roundRect(80, 225, 115, 88, 14);
    ctx.fill();

    ctx.fillStyle = foilColor;
    ctx.font = "bold 38px 'Courier New', monospace";
    ctx.fillText("SOVEREIGN 24K MEMBER", 74, 495);
    ctx.font = "600 22px sans-serif";
    ctx.fillText("SOLID METAL • NFC ENCRYPTED", 74, 545);

    ctx.beginPath();
    ctx.arc(885, 505, 48, 0, Math.PI * 2);
    ctx.strokeStyle = foilColor;
    ctx.lineWidth = 3;
    ctx.stroke();
    ctx.font = "bold 38px Georgia, serif";
    ctx.fillText("A", 871, 518);

    tex.needsUpdate = true;
  }

  const sideMat = new THREE.MeshStandardMaterial({ color: "#e2b857", metalness: 0.94, roughness: 0.2 });
  const faceMat = new THREE.MeshStandardMaterial({ map: tex, metalness: 0.88, roughness: 0.22 });

  // Main Hero 3D Card
  const mainCard = new THREE.Mesh(
    new THREE.BoxGeometry(3.45, 2.18, 0.048),
    [sideMat, sideMat, sideMat, sideMat, faceMat, faceMat]
  );
  scene.add(mainCard);

  // Secondary Floating Background Card for Depth
  const backCardMat = new THREE.MeshStandardMaterial({ color: "#c59b27", metalness: 0.95, roughness: 0.18 });
  const backCard = new THREE.Mesh(new THREE.BoxGeometry(3.2, 2.0, 0.04), backCardMat);
  backCard.position.set(-0.65, -0.35, -0.65);
  backCard.rotation.set(0.15, -0.35, -0.12);
  scene.add(backCard);

  paintHeroCard("#14171f", "#e2b857");

  // Hero Alloy Switcher Buttons
  document.querySelectorAll(".hero-alloy-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".hero-alloy-btn").forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      sideMat.color.set(btn.dataset.foil);
      paintHeroCard(btn.dataset.card, btn.dataset.foil);
    });
  });

  window.addEventListener("resize", () => {
    const w = mount.clientWidth;
    const h = mount.clientHeight;
    if (w > 0 && h > 0) {
      camera.aspect = w / h;
      camera.updateProjectionMatrix();
      renderer.setSize(w, h);
    }
  });

  function animate() {
    requestAnimationFrame(animate);
    const t = Date.now() * 0.001;
    mainCard.rotation.y = Math.sin(t * 0.75) * 0.48;
    mainCard.rotation.x = Math.cos(t * 0.6) * 0.14;
    mainCard.position.y = Math.sin(t * 1.4) * 0.08;

    backCard.rotation.y = -0.35 + Math.cos(t * 0.65) * 0.25;
    backCard.position.y = -0.35 + Math.cos(t * 1.2) * 0.06;

    controls.update();
    renderer.render(scene, camera);
  }
  animate();
})();
