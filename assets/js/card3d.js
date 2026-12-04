/**
 * Aurelia Vault v2 — Studio 3D Metallic Card Configurator (30 Base Alloys)
 */
(function () {
  "use strict";

  const mount = document.getElementById("card3dMount");
  if (!mount || typeof THREE === "undefined") return;

  const isEn = window.APP_LANG === "en";

  const scene = new THREE.Scene();
  const width = mount.clientWidth || 800;
  const height = mount.clientHeight || 620;

  const camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 100);
  camera.position.set(0, 0.3, 6.2);

  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
  renderer.setSize(width, height);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.25;
  mount.appendChild(renderer.domElement);

  const controls = new THREE.OrbitControls(camera, renderer.domElement);
  controls.enableDamping = true;
  controls.dampingFactor = 0.06;
  controls.minDistance = 3.5;
  controls.maxDistance = 9.5;

  scene.add(new THREE.AmbientLight(0xffffff, 0.55));
  const keyLight = new THREE.DirectionalLight(0xfff4dc, 1.8);
  keyLight.position.set(4, 5, 6);
  scene.add(keyLight);

  const rimLight = new THREE.DirectionalLight(0x93c5fd, 1.1);
  rimLight.position.set(-5, -3, -5);
  scene.add(rimLight);

  const goldAccentLight = new THREE.PointLight(0xe2b857, 1.2, 12);
  goldAccentLight.position.set(-3, 3, 4);
  scene.add(goldAccentLight);

  const frontCanvas = document.createElement("canvas");
  frontCanvas.width = 1024;
  frontCanvas.height = 640;
  const fCtx = frontCanvas.getContext("2d");
  const frontTexture = new THREE.CanvasTexture(frontCanvas);
  frontTexture.anisotropy = 8;

  const backCanvas = document.createElement("canvas");
  backCanvas.width = 1024;
  backCanvas.height = 640;
  const bCtx = backCanvas.getContext("2d");
  const backTexture = new THREE.CanvasTexture(backCanvas);
  backTexture.anisotropy = 8;

  function drawBrushedMetalBase(ctx, baseColor, foilColor) {
    ctx.fillStyle = baseColor;
    ctx.fillRect(0, 0, 1024, 640);

    ctx.strokeStyle = "rgba(255,255,255,0.035)";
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
  }

  function renderCardTextures() {
    const holderName = (document.getElementById("inpHolderName").value || "FAISAL AL-MAKTOUM").toUpperCase();
    const orgName    = (document.getElementById("inpOrgName").value || "AURELIA PRIVATE").toUpperCase();
    const cardTitle  = (document.getElementById("inpCardTitle").value || "SOVEREIGN MEMBER").toUpperCase();
    const cardColor  = document.getElementById("inpCardColor").value || "#14171f";
    const foilColor  = document.getElementById("inpFoilColor").value || "#e2b857";
    const chipFinish = document.getElementById("inpChipFinish").value || "gold";

    drawBrushedMetalBase(fCtx, cardColor, foilColor);

    fCtx.fillStyle = foilColor;
    fCtx.font = "bold 36px Georgia, serif";
    fCtx.fillText(orgName, 74, 105);

    fCtx.font = "600 20px sans-serif";
    fCtx.fillText("ZÜRICH • SWITZERLAND", 74, 138);

    fCtx.strokeStyle = foilColor;
    fCtx.lineWidth = 4;
    for (let r = 14; r <= 38; r += 12) {
      fCtx.beginPath();
      fCtx.arc(900, 105, r, -Math.PI / 4, Math.PI / 4);
      fCtx.stroke();
    }

    const chipGrad = fCtx.createLinearGradient(80, 220, 195, 310);
    if (chipFinish === "silver") {
      chipGrad.addColorStop(0, "#f8fafc");
      chipGrad.addColorStop(0.5, "#94a3b8");
      chipGrad.addColorStop(1, "#e2e8f0");
    } else {
      chipGrad.addColorStop(0, "#fef08a");
      chipGrad.addColorStop(0.5, "#ca8a04");
      chipGrad.addColorStop(1, "#facc15");
    }
    fCtx.fillStyle = chipGrad;
    fCtx.beginPath();
    fCtx.roundRect(80, 225, 115, 88, 14);
    fCtx.fill();

    fCtx.fillStyle = foilColor;
    fCtx.font = "bold 40px 'Courier New', monospace";
    fCtx.fillText(holderName, 74, 495);

    fCtx.font = "600 22px sans-serif";
    fCtx.fillText(cardTitle, 74, 545);

    fCtx.beginPath();
    fCtx.arc(885, 505, 48, 0, Math.PI * 2);
    fCtx.strokeStyle = foilColor;
    fCtx.lineWidth = 3;
    fCtx.stroke();
    fCtx.font = "bold 38px Georgia, serif";
    fCtx.fillText("A", 871, 518);

    frontTexture.needsUpdate = true;

    // Back Face
    drawBrushedMetalBase(bCtx, cardColor, foilColor);
    bCtx.fillStyle = "#080a0e";
    bCtx.fillRect(30, 85, 964, 92);

    bCtx.fillStyle = foilColor;
    bCtx.font = "bold 26px Georgia, serif";
    bCtx.fillText("AURELIA VAULT PRIVATE CONCIERGE", 74, 255);

    bCtx.font = "500 22px 'Courier New', monospace";
    bCtx.fillText("MEMBER ID: 4921  8840  0019  7742", 74, 315);
    bCtx.fillText("VALID THRU: 12/30    •    NFC ENCRYPTED", 74, 360);

    bCtx.strokeStyle = foilColor;
    bCtx.lineWidth = 3;
    bCtx.strokeRect(810, 410, 130, 130);
    bCtx.fillStyle = foilColor;
    bCtx.fillRect(830, 430, 35, 35);
    bCtx.fillRect(885, 430, 35, 35);
    bCtx.fillRect(830, 485, 35, 35);
    bCtx.fillRect(880, 480, 40, 40);

    bCtx.font = "500 18px sans-serif";
    bCtx.fillText("CRAFTED IN SOLID METAL • SWITZERLAND", 74, 540);

    backTexture.needsUpdate = true;
  }

  const sideMat  = new THREE.MeshStandardMaterial({ color: "#e2b857", metalness: 0.92, roughness: 0.22 });
  const frontMat = new THREE.MeshStandardMaterial({ map: frontTexture, metalness: 0.85, roughness: 0.24 });
  const backMat  = new THREE.MeshStandardMaterial({ map: backTexture, metalness: 0.85, roughness: 0.24 });

  const cardMesh = new THREE.Mesh(
    new THREE.BoxGeometry(3.4, 2.14, 0.045),
    [sideMat, sideMat, sideMat, sideMat, frontMat, backMat]
  );
  scene.add(cardMesh);

  renderCardTextures();

  function updateTotalCost() {
    const base = parseFloat(document.getElementById("inpBasePrice").value || "950");
    const qty  = Math.max(1, parseInt(document.getElementById("inpQuantity").value || "1", 10));
    const total = base * qty;
    document.getElementById("cardTotalCostDisplay").textContent =
      total.toLocaleString("en-US") + (isEn ? " SAR" : " ر.س");
  }

  ["inpHolderName", "inpOrgName", "inpCardTitle", "inpCardColor", "inpFoilColor", "inpChipFinish"].forEach((id) => {
    const el = document.getElementById(id);
    if (el) {
      el.addEventListener("input", () => {
        sideMat.color.set(document.getElementById("inpFoilColor").value);
        renderCardTextures();
      });
    }
  });

  document.getElementById("inpQuantity").addEventListener("input", updateTotalCost);

  document.querySelectorAll(".swatch-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".swatch-btn").forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      document.getElementById("inpMaterialPreset").value = btn.dataset.preset;
      document.getElementById("inpCardColor").value = btn.dataset.card;
      document.getElementById("inpFoilColor").value = btn.dataset.foil;
      document.getElementById("inpBasePrice").value = btn.dataset.price;

      sideMat.color.set(btn.dataset.foil);
      renderCardTextures();
      updateTotalCost();
    });
  });

  let autoSpin = true;
  let targetFlipY = 0;

  document.getElementById("flipCardBtn").addEventListener("click", () => {
    autoSpin = false;
    document.getElementById("toggleAutoSpinBtn").textContent = isEn ? "Auto-Showcase: OFF" : "تدوير تلقائي: متوقف";
    targetFlipY = Math.abs(targetFlipY) < 0.1 ? Math.PI : 0;
  });

  document.getElementById("toggleAutoSpinBtn").addEventListener("click", (e) => {
    autoSpin = !autoSpin;
    e.target.textContent = autoSpin
      ? (isEn ? "Auto-Showcase: ON" : "تدوير تلقائي: مفعّل")
      : (isEn ? "Auto-Showcase: OFF" : "تدوير تلقائي: متوقف");
  });

  document.getElementById("customCardForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const base = parseFloat(document.getElementById("inpBasePrice").value || "950");
    const qty  = Math.max(1, parseInt(document.getElementById("inpQuantity").value || "1", 10));

    const res = await fetch("api/cards.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        action: "create",
        holder_name: document.getElementById("inpHolderName").value.trim(),
        organization_name: document.getElementById("inpOrgName").value.trim(),
        card_title: document.getElementById("inpCardTitle").value.trim(),
        material_preset: document.getElementById("inpMaterialPreset").value,
        card_color: document.getElementById("inpCardColor").value,
        foil_color: document.getElementById("inpFoilColor").value,
        chip_finish: document.getElementById("inpChipFinish").value,
        quantity: qty,
        total_price: base * qty
      })
    });
    const data = await res.json();
    if (data.success) {
      window.showVaultToast(isEn ? "Card commissioned (" + data.order_ref + ")" : "تم اعتماد تصميم البطاقة (" + data.order_ref + ")");
      setTimeout(() => { location.href = "vault.php"; }, 900);
    }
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
    if (autoSpin) {
      cardMesh.rotation.y += 0.008;
      cardMesh.rotation.x = Math.sin(Date.now() * 0.0012) * 0.12;
    } else {
      cardMesh.rotation.y += (targetFlipY - cardMesh.rotation.y) * 0.1;
      cardMesh.rotation.x += (0 - cardMesh.rotation.x) * 0.1;
    }
    controls.update();
    renderer.render(scene, camera);
  }
  animate();
})();
