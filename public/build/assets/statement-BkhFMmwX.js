var e=e=>{let t=e.querySelector(`img`),n=e.querySelector(`canvas`);if(!t||!n||window.matchMedia(`(prefers-reduced-motion: reduce)`).matches)return;let r=n.getContext(`webgl`,{alpha:!1,antialias:!1,depth:!1,failIfMajorPerformanceCaveat:!0});if(!r)return;let i=r.createProgram();if([[r.VERTEX_SHADER,`
attribute vec2 position;
void main() { gl_Position = vec4(position, 0.0, 1.0); }
`],[r.FRAGMENT_SHADER,`
precision highp float;
uniform sampler2D photo;
uniform vec2 size;
uniform vec4 crop;
uniform float time;
uniform vec2 pointer;

const vec2 PHOTO = vec2(1672.0, 941.0);
const vec3 BLUE = vec3(0.30, 0.52, 1.0);
const vec3 VIOLET = vec3(0.66, 0.30, 1.0);

float bell(float x, float width) { return exp(-0.5 * x * x / (width * width)); }

float side(vec2 p, vec2 a, vec2 b) {
  vec2 e = normalize(b - a);
  return e.x * (p.y - a.y) - e.y * (p.x - a.x);
}

// odległość do najbliższej krawędzi czworokąta, dodatnia w środku
float quad(vec2 p, vec2 a, vec2 b, vec2 c, vec2 d) {
  return min(min(side(p, a, b), side(p, b, c)), min(side(p, c, d), side(p, d, a)));
}

// błysk biegnący wzdłuż krawędzi
float glint(vec2 p, vec2 a, vec2 b, float phase) {
  vec2 e = b - a;
  float along = dot(p - a, e) / dot(e, e);
  float away = length(p - a - e * clamp(along, 0.0, 1.0));
  float head = fract(time / 10.0 + phase) * 2.4 - 0.7;
  return (bell(away, 1.5) + 0.22 * bell(away, 7.0)) * bell(along - head, 0.13);
}

// mieniący się odblask przesuwający się w poprzek szyby
vec3 shimmer(vec2 p, vec2 origin, float width, float phase, vec3 tint) {
  float x = dot(p - origin, vec2(0.93, 0.37)) / width;
  float head = fract(time / 14.0 + phase) * 2.6 - 0.8;
  float band = bell(x - head, 0.13) + 0.55 * bell(x - head - 0.27, 0.035);
  vec3 hue = mix(tint, mix(BLUE, VIOLET, 0.5 + 0.5 * sin(x * 5.0 + time * 0.5)), 0.7);
  return hue * band;
}

const float STEP = 1.32;
const float CYCLE = 6.6;

// ile sekund minęło od (lub zostało do) środka danego kroku
float since(float step) { return mod(time - step * STEP + CYCLE * 0.5, CYCLE) - CYCLE * 0.5; }

float card(vec2 p, vec2 center, float step) {
  vec2 l = p - center;
  l = vec2(l.x * 0.966 + l.y * 0.259, -l.x * 0.259 + l.y * 0.966);
  float shape = smoothstep(1.25, 0.75, max(abs(l.x) / 66.0, abs(l.y) / 33.0));
  return shape * bell(since(step), 0.50);
}

// impuls biegnący strzałką do następnego kafelka
float pulse(vec2 p, vec2 a, vec2 b, float step) {
  float t = since(step + 0.5) / 0.66 + 0.5;
  float away = length(p - mix(a, b, clamp(t, 0.0, 1.0)));
  return (bell(away, 3.0) + 0.45 * bell(away, 11.0)) * smoothstep(-0.25, 0.1, t) * smoothstep(1.25, 0.9, t);
}

vec2 random(vec2 cell) {
  return fract(sin(vec2(dot(cell, vec2(127.1, 311.7)), dot(cell, vec2(269.5, 183.3)))) * 43758.5453);
}

// drobinki światła: jedna na pole siatki, każda płynie w górę i migocze we własnym rytmie
float dust(vec2 p, float grid, float speed, float radius) {
  p += vec2(14.0 * sin(time * 0.21 + p.y * 0.004), time * speed);
  vec2 cell = floor(p / grid);
  vec2 seed = random(cell);
  vec2 spot = (cell + 0.25 + 0.5 * seed) * grid;
  float away = length(p - spot);
  float twinkle = 0.5 + 0.5 * sin(time * (0.5 + seed.x) + seed.y * 6.283);
  return (bell(away, radius) + 0.16 * bell(away, radius * 4.0)) * twinkle * twinkle * step(0.35, seed.y);
}

void main() {
  vec2 uv = vec2(gl_FragCoord.x / size.x, 1.0 - gl_FragCoord.y / size.y) * crop.zw + crop.xy;
  // kamera: zbliża się i oddala względem prawej strony, żeby panel z ikonami nie uciekał z kadru
  const vec2 FOCUS = vec2(0.75, 0.5);
  uv = (uv - FOCUS) / (1.058 + 0.014 * sin(time * 0.22)) + FOCUS + pointer * vec2(0.010, 0.016) + vec2(0.004 * sin(time * 0.27), 0.006 * sin(time * 0.21 + 1.0));
  vec2 p = uv * PHOTO;

  float laptop = smoothstep(-2.0, 3.0, quad(p, vec2(918.0, 208.0), vec2(1452.0, 345.0), vec2(1318.0, 775.0), vec2(750.0, 592.0)));

  // Unoszą się tylko ikony wewnątrz szyb. Przy krawędzi szyby ruch spada do zera,
  // więc nic poza nią (kamień, laptop, obrys szkła) się nie wygina.
  vec2 floatRight = vec2(0.0, 6.0 * sin(time * 0.55));
  vec2 floatLeft = vec2(0.0, -5.0 * sin(time * 0.48));
  float right = smoothstep(2.0, 36.0, quad(p, vec2(1472.0, 278.0), vec2(1639.0, 243.0), vec2(1625.0, 632.0), vec2(1450.0, 626.0)));
  float left = smoothstep(2.0, 24.0, quad(p, vec2(528.0, 160.0), vec2(640.0, 194.0), vec2(572.0, 570.0), vec2(452.0, 555.0)));
  vec2 q = p - (floatRight * right + floatLeft * left);

  vec3 color = texture2D(photo, q / PHOTO).rgb;

  float pane = smoothstep(0.0, 2.0, quad(p, vec2(453.0, 76.0), vec2(775.0, 176.0), vec2(712.0, 588.0), vec2(345.0, 638.0)));
  float slab = smoothstep(0.0, 2.0, quad(p, vec2(1080.0, 185.0), vec2(1557.0, 123.0), vec2(1552.0, 631.0), vec2(1060.0, 587.0))) * (1.0 - laptop);
  float panel = smoothstep(0.0, 2.0, quad(p, vec2(1472.0, 278.0), vec2(1639.0, 243.0), vec2(1625.0, 632.0), vec2(1450.0, 626.0)));
  slab *= 1.0 - panel;

  vec3 light = shimmer(p, vec2(400.0, 80.0), 420.0, 0.10, BLUE) * pane * 0.24;
  light += shimmer(p, vec2(1080.0, 130.0), 500.0, 0.55, mix(BLUE, VIOLET, 0.6)) * slab * 0.30;
  light += shimmer(p, vec2(1450.0, 250.0), 230.0, 0.85, VIOLET) * panel * 0.30;

  // odblask mocniej wydobywa to, co na zdjęciu i tak jest jasne
  color += light * (0.75 + 1.6 * dot(color, vec3(0.3, 0.5, 0.2)));

  color += BLUE * glint(p, vec2(345.0, 638.0), vec2(453.0, 76.0), 0.00) * 0.55;
  color += BLUE * glint(p, vec2(453.0, 76.0), vec2(775.0, 176.0), 0.12) * 0.45;
  color += mix(BLUE, VIOLET, 0.6) * glint(p, vec2(1080.0, 185.0), vec2(1557.0, 123.0), 0.40) * 0.65;
  color += VIOLET * glint(p, vec2(1557.0, 123.0), vec2(1553.0, 262.0), 0.52) * 0.65;
  color += VIOLET * glint(p, vec2(1472.0, 278.0), vec2(1639.0, 243.0), 0.70) * 0.60;
  color += VIOLET * glint(p, vec2(1639.0, 243.0), vec2(1625.0, 632.0), 0.80) * 0.60;
  color += VIOLET * glint(p, vec2(1452.0, 345.0), vec2(1322.0, 770.0), 0.20) * 0.50;

  // automatyzacja na ekranie: Trigger, AI, Create task, Add to CRM, Send email
  float run = card(p, vec2(1034.0, 372.0), 0.0) + card(p, vec2(1174.0, 408.0), 1.0) + card(p, vec2(1321.0, 447.0), 2.0)
            + card(p, vec2(1234.0, 537.0), 3.0) + card(p, vec2(1047.0, 483.0), 4.0);
  color += (color * 0.75 + mix(BLUE, VIOLET, 0.55) * 0.085) * run;

  float spark = pulse(p, vec2(1088.0, 387.0), vec2(1114.0, 394.0), 0.0) + pulse(p, vec2(1236.0, 423.0), vec2(1262.0, 431.0), 1.0)
              + pulse(p, vec2(1309.0, 478.0), vec2(1296.0, 522.0), 2.0) + pulse(p, vec2(1170.0, 520.0), vec2(1108.0, 500.0), 3.0)
              + pulse(p, vec2(1041.0, 449.0), vec2(1054.0, 408.0), 4.0);
  color += mix(BLUE, VIOLET, 0.5) * spark * 1.1;

  // wykresy na dole ekranu rozjaśniają się falą
  float charts = laptop * smoothstep(0.0, 60.0, side(p, vec2(815.0, 490.0), vec2(1345.0, 632.0)));
  color += color * charts * bell(fract(time / CYCLE) * 1.5 - 0.25 - (p.x - 780.0) / 560.0, 0.14) * 0.9;

  float motes = dust(p, 118.0, 9.0, 1.5) * 0.65 + dust(p + 400.0, 190.0, 15.0, 2.4) * 0.80;
  color += mix(BLUE, VIOLET, smoothstep(300.0, 1300.0, p.x)) * motes * (1.0 - 0.85 * laptop);

  // światła w rogach lekko oddychają
  color *= 1.0 + 0.20 * sin(time * 0.6) * bell(length(p - vec2(1640.0, 120.0)), 380.0)
               + 0.20 * sin(time * 0.5 + 2.0) * bell(length(p - vec2(60.0, 60.0)), 380.0);

  gl_FragColor = vec4(color, 1.0);
}
`]].forEach(([e,t])=>{let n=r.createShader(e);r.shaderSource(n,t),r.compileShader(n),r.attachShader(i,n)}),r.linkProgram(i),!r.getProgramParameter(i,r.LINK_STATUS))return;r.useProgram(i),r.bindBuffer(r.ARRAY_BUFFER,r.createBuffer()),r.bufferData(r.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),r.STATIC_DRAW);let a=r.getAttribLocation(i,`position`);r.enableVertexAttribArray(a),r.vertexAttribPointer(a,2,r.FLOAT,!1,0,0),r.bindTexture(r.TEXTURE_2D,r.createTexture()),r.texImage2D(r.TEXTURE_2D,0,r.RGB,r.RGB,r.UNSIGNED_BYTE,t),[[r.TEXTURE_MIN_FILTER,r.LINEAR],[r.TEXTURE_MAG_FILTER,r.LINEAR],[r.TEXTURE_WRAP_S,r.CLAMP_TO_EDGE],[r.TEXTURE_WRAP_T,r.CLAMP_TO_EDGE]].forEach(([e,t])=>r.texParameteri(r.TEXTURE_2D,e,t));let o=Object.fromEntries([`size`,`crop`,`time`,`pointer`].map(e=>[e,r.getUniformLocation(i,e)])),s=0,c=0,l=0,u={x:0,y:0},d={x:0,y:0},f=()=>{r.uniform1f(o.time,c),r.uniform2f(o.pointer,d.x,d.y),r.drawArrays(r.TRIANGLES,0,3)},p=e=>{s=requestAnimationFrame(p);let t=Math.min((e-l)/1e3,.1),n=1-Math.exp(-t*2.5);c+=t,l=e,d.x+=(u.x-d.x)*n,d.y+=(u.y-d.y)*n,f()};if(new ResizeObserver(()=>{let{offsetWidth:e,offsetHeight:i}=n;if(!e||!i)return;let a=Math.min(window.devicePixelRatio||1,Math.max(1,1672/e),2);n.width=Math.round(e*a),n.height=Math.round(i*a),r.viewport(0,0,n.width,n.height);let s=Math.max(e/t.naturalWidth,i/t.naturalHeight),c=[e/(t.naturalWidth*s),i/(t.naturalHeight*s)],[l,u]=getComputedStyle(t).objectPosition.split(` `).map(e=>parseFloat(e)/100);r.uniform2f(o.size,n.width,n.height),r.uniform4f(o.crop,(1-c[0])*l,(1-c[1])*u,c[0],c[1]),f()}).observe(n),window.matchMedia(`(hover: hover) and (pointer: fine)`).matches){let t=e.parentElement;t.addEventListener(`pointermove`,e=>{let n=t.getBoundingClientRect();u.x=(e.clientX-n.left)/n.width-.5,u.y=(e.clientY-n.top)/n.height-.5}),t.addEventListener(`pointerleave`,()=>Object.assign(u,{x:0,y:0}))}n.classList.remove(`opacity-0`),new IntersectionObserver(([e])=>{cancelAnimationFrame(s),e.isIntersecting&&(l=performance.now(),s=requestAnimationFrame(p))}).observe(n)};document.querySelectorAll(`[data-statement-scene]`).forEach(t=>{let n=t.querySelector(`img`);n&&(n.complete&&n.naturalWidth?e(t):n.addEventListener(`load`,()=>e(t),{once:!0}))});