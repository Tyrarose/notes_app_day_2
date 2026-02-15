import type { Directive } from 'vue';

interface Point { x: number; y: number; age: number; }
interface Ripple { x: number; y: number; radius: number; opacity: number; }

export const vNeonTrail: Directive = {
  mounted(el: HTMLElement) {
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    canvas.style.cssText = 'position:fixed;top:0;left:0;pointer-events:none;z-index:9999;';
    
    let points: Point[] = [];
    let ripples: Ripple[] = [];
    const maxAge = 5;
    const maxPoints = 50;

    const resize = () => {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    };

    window.addEventListener('resize', resize);
    resize();

    window.addEventListener('mousemove', (e) => {
      points.push({ x: e.clientX, y: e.clientY, age: 0 });
      if (points.length > maxPoints) points.shift();
    });

    window.addEventListener('mousedown', (e) => {
      ripples.push({ x: e.clientX, y: e.clientY, radius: 2, opacity: 1 });
    });

    const animate = () => {
      ctx.clearRect(0, 0, canvas.width, canvas.height);

      if (points.length > 1) {
        ctx.beginPath();
        ctx.lineWidth = 8;
        ctx.strokeStyle = '#ec4899';
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        
        for (let i = 0; i < points.length; i++) {
          const p = points[i];
          if (!p) continue;
          
          p.age++;
          if (p.age > maxAge) {
            points.splice(i, 1);
            i--;
            continue;
          }

          const prevP = points[i - 1];
          if (prevP) {
            ctx.globalAlpha = (1 - p.age / maxAge) * 0.3; 
            ctx.moveTo(prevP.x, prevP.y);
            ctx.lineTo(p.x, p.y);
          }
        }
        ctx.stroke();

        ctx.beginPath();
        ctx.lineWidth = 2;
        ctx.strokeStyle = '#ffffff';
        for (let i = 1; i < points.length; i++) {
          const p = points[i];
          const prevP = points[i - 1];
          if (p && prevP) {
            ctx.globalAlpha = (1 - p.age / maxAge);
            ctx.moveTo(prevP.x, prevP.y);
            ctx.lineTo(p.x, p.y);
          }
        }
        ctx.stroke();
      }

      ctx.lineWidth = 3;
      ctx.strokeStyle = '#ec4899';
      for (let i = 0; i < ripples.length; i++) {
        const r = ripples[i];
        if (!r) continue;

        ctx.beginPath();
        ctx.globalAlpha = r.opacity;
        ctx.arc(r.x, r.y, r.radius, 0, Math.PI * 2);
        ctx.stroke();

        r.radius += 4;
        r.opacity -= 0.02;

        if (r.opacity <= 0) {
          ripples.splice(i, 1);
          i--;
        }
      }

      requestAnimationFrame(animate);
    };

    animate();
    el.appendChild(canvas);
  }
};