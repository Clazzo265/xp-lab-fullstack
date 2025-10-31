// js/main.js - cursor, fade-in, three.js water
(function(){
  const cursor = document.createElement('div'); cursor.id='xp-cursor'; document.body.appendChild(cursor);
  document.addEventListener('mousemove', e => { cursor.style.left = e.clientX + 'px'; cursor.style.top = e.clientY + 'px'; });
  document.addEventListener('mousedown', ()=> cursor.style.transform='translate(-50%,-50%) scale(0.85)');
  document.addEventListener('mouseup', ()=> cursor.style.transform='translate(-50%,-50%) scale(1)');
  window.addEventListener('load', ()=> document.querySelectorAll('.fade-in').forEach((el,i)=>setTimeout(()=>el.classList.add('show'),120*i)));

  const canvas = document.getElementById('bgCanvas');
  const supportsWebGL = (function(){ try{ const c=document.createElement('canvas'); return !!(window.WebGLRenderingContext && (c.getContext('webgl')||c.getContext('experimental-webgl')));}catch(e){return false;} })();
  if(!canvas || !supportsWebGL){ console.warn('No WebGL - skipping water'); return; }
  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(55, innerWidth/innerHeight, 0.1, 1000);
  const renderer = new THREE.WebGLRenderer({canvas:canvas, alpha:true, antialias:true});
  renderer.setPixelRatio(window.devicePixelRatio); renderer.setSize(innerWidth, innerHeight);
  const geom = new THREE.PlaneGeometry(120,120,140,140);
  const mat = new THREE.MeshPhongMaterial({color:0x0b63a1, transparent:true, opacity:0.78, shininess:25, side:THREE.DoubleSide});
  scene.add(new THREE.DirectionalLight(0xffffff,0.6)); scene.add(new THREE.AmbientLight(0xffffff,0.35));
  const plane = new THREE.Mesh(geom, mat); plane.rotation.x = -Math.PI/2.6; plane.position.y=-2.2; scene.add(plane);
  camera.position.set(0,10,30); camera.lookAt(0,0,0);
  const pos = geom.attributes.position.array;
  function animate(){ requestAnimationFrame(animate); const t=performance.now()*0.001; for(let i=0;i<pos.length;i+=3){ const x=pos[i], y=pos[i+1]; pos[i+2] = Math.sin((x*0.12)+t*1.6)*0.6 + Math.cos((y*0.08)-t*1.2)*0.5; } geom.attributes.position.needsUpdate=true; geom.computeVertexNormals(); renderer.render(scene, camera); }
  animate();
  window.addEventListener('resize', ()=>{ renderer.setSize(innerWidth, innerHeight); camera.aspect = innerWidth/innerHeight; camera.updateProjectionMatrix(); });
})();
