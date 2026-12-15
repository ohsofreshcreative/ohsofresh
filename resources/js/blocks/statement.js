// Delikatny ruch na zdjęciu z laptopem: mieniące się szkła, błyski na krawędziach,
// unoszące się w szybach ikony, drobinki światła, automatyzacja idąca kafelek po kafelku
// i kadr, który lekko podąża za myszką.
// Współrzędne szyb są w pikselach oryginalnego zdjęcia (1672 x 941).
const VERTEX = `
attribute vec2 position;
void main() { gl_Position = vec4(position, 0.0, 1.0); }
`;

const FRAGMENT = `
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
`;

const start = (scene) => {
  const photo = scene.querySelector('img');
  const canvas = scene.querySelector('canvas');
  if (!photo || !canvas || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  // Bez karty graficznej ruch by się zacinał, wtedy zostaje samo zdjęcie.
  const gl = canvas.getContext('webgl', { alpha: false, antialias: false, depth: false, failIfMajorPerformanceCaveat: true });
  if (!gl) return;

  const program = gl.createProgram();
  [[gl.VERTEX_SHADER, VERTEX], [gl.FRAGMENT_SHADER, FRAGMENT]].forEach(([type, source]) => {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, source);
    gl.compileShader(shader);
    gl.attachShader(program, shader);
  });
  gl.linkProgram(program);
  if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return;
  gl.useProgram(program);

  gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
  const position = gl.getAttribLocation(program, 'position');
  gl.enableVertexAttribArray(position);
  gl.vertexAttribPointer(position, 2, gl.FLOAT, false, 0, 0);

  gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
  gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, photo);
  [[gl.TEXTURE_MIN_FILTER, gl.LINEAR], [gl.TEXTURE_MAG_FILTER, gl.LINEAR], [gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE], [gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE]]
    .forEach(([name, value]) => gl.texParameteri(gl.TEXTURE_2D, name, value));

  const uniforms = Object.fromEntries(
    ['size', 'crop', 'time', 'pointer'].map((name) => [name, gl.getUniformLocation(program, name)])
  );
  let frame = 0;
  let elapsed = 0;
  let previous = 0;
  const target = { x: 0, y: 0 };
  const pointer = { x: 0, y: 0 };

  const draw = () => {
    gl.uniform1f(uniforms.time, elapsed);
    gl.uniform2f(uniforms.pointer, pointer.x, pointer.y);
    gl.drawArrays(gl.TRIANGLES, 0, 3);
  };

  const tick = (now) => {
    frame = requestAnimationFrame(tick);
    const delta = Math.min((now - previous) / 1000, 0.1);
    const ease = 1 - Math.exp(-delta * 2.5);
    elapsed += delta;
    previous = now;
    pointer.x += (target.x - pointer.x) * ease;
    pointer.y += (target.y - pointer.y) * ease;
    draw();
  };

  new ResizeObserver(() => {
    const { offsetWidth: width, offsetHeight: height } = canvas;
    if (!width || !height) return;
    // większe płótno niż samo zdjęcie nic by nie dało
    const scale = Math.min(window.devicePixelRatio || 1, Math.max(1, 1672 / width), 2);
    canvas.width = Math.round(width * scale);
    canvas.height = Math.round(height * scale);
    gl.viewport(0, 0, canvas.width, canvas.height);

    // ten sam kadr co `object-fit: cover` na zdjęciu
    const cover = Math.max(width / photo.naturalWidth, height / photo.naturalHeight);
    const visible = [width / (photo.naturalWidth * cover), height / (photo.naturalHeight * cover)];
    const [x, y] = getComputedStyle(photo).objectPosition.split(' ').map((value) => parseFloat(value) / 100);
    gl.uniform2f(uniforms.size, canvas.width, canvas.height);
    gl.uniform4f(uniforms.crop, (1 - visible[0]) * x, (1 - visible[1]) * y, visible[0], visible[1]);
    draw();
  }).observe(canvas);

  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const section = scene.parentElement;
    section.addEventListener('pointermove', (event) => {
      const box = section.getBoundingClientRect();
      target.x = (event.clientX - box.left) / box.width - 0.5;
      target.y = (event.clientY - box.top) / box.height - 0.5;
    });
    section.addEventListener('pointerleave', () => Object.assign(target, { x: 0, y: 0 }));
  }

  canvas.classList.remove('opacity-0');

  new IntersectionObserver(([entry]) => {
    cancelAnimationFrame(frame);
    if (!entry.isIntersecting) return;
    previous = performance.now();
    frame = requestAnimationFrame(tick);
  }).observe(canvas);
};

document.querySelectorAll('[data-statement-scene]').forEach((scene) => {
  const photo = scene.querySelector('img');
  if (!photo) return;
  if (photo.complete && photo.naturalWidth) start(scene);
  else photo.addEventListener('load', () => start(scene), { once: true });
});
