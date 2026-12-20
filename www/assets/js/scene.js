/* 배경 한 장: 그라데이션, 알갱이, 유리 구체, 첫 전환의 원형 물결을 셰이더 하나로 그린다 */
const VS = `#version 300 es
in vec2 p;void main(){gl_Position=vec4(p,0.,1.);}`;

const FS = `#version 300 es
precision highp float;
out vec4 o;
uniform vec2 r,m;
uniform float t,ring,wave,grain,px;
uniform vec4 S;        /* 구체: x, y, 반지름, 회전. 모든 구간이 이 구체 하나를 쓴다 */
uniform float K;       /* 구체 선의 세기 */
uniform float Q;       /* 구체 표면: 0 흐르는 선, 1 맞물린 판, 2 점으로 찍은 지구 */
uniform vec3 M;        /* 배경 색감: 하늘 파랑의 양, 청록의 양, 좌우 뒤집기 */
uniform vec4 H;        /* 마우스: x, y, 움직인 방향과 세기 */
uniform float G;       /* 마우스가 화면 위에 있는 정도 */
uniform sampler2D txt; /* 첫 진입 글자의 거리 지도 */
uniform vec4 T,D;      /* T 글자: 중심 y, 너비, 확대, 나타난 정도  D 점: x, y, 반지름, 번짐 폭 */
uniform float ratio;
uniform vec3 seam;    /* 색이 이어지는 경계: 높이, 번짐 폭, 위쪽이 깊은 색이면 1 */

float h2(uvec3 v){v=v*1664525u+1013904223u;v.x+=v.y*v.z;v.y+=v.z*v.x;v.z+=v.x*v.y;v^=v>>16u;v.x+=v.y*v.z;return float(v.x>>8u)/16777215.;}
vec3 h3(vec3 p){p=vec3(dot(p,vec3(127.1,311.7,74.7)),dot(p,vec3(269.5,183.3,246.1)),dot(p,vec3(113.5,271.9,124.6)));return fract(sin(p)*43758.5453)*2.-1.;}
float gn(vec3 p){
  vec3 i=floor(p),f=fract(p),u=f*f*f*(f*(f*6.-15.)+10.);
  return mix(mix(mix(dot(h3(i),f),dot(h3(i+vec3(1,0,0)),f-vec3(1,0,0)),u.x),
                 mix(dot(h3(i+vec3(0,1,0)),f-vec3(0,1,0)),dot(h3(i+vec3(1,1,0)),f-vec3(1,1,0)),u.x),u.y),
             mix(mix(dot(h3(i+vec3(0,0,1)),f-vec3(0,0,1)),dot(h3(i+vec3(1,0,1)),f-vec3(1,0,1)),u.x),
                 mix(dot(h3(i+vec3(0,1,1)),f-vec3(0,1,1)),dot(h3(i+vec3(1,1,1)),f-vec3(1,1,1)),u.x),u.y),u.z);
}
mat3 ry(float a){float c=cos(a),s=sin(a);return mat3(c,0,-s,0,1,0,s,0,c);}
mat3 rx(float a){float c=cos(a),s=sin(a);return mat3(1,0,0,0,c,s,0,-s,c);}
float blob(vec2 p,vec2 c,vec2 s){p=(p-c)/s;return exp(-dot(p,p));}

const vec3 ICE=vec3(.925,.972,.968),MINT=vec3(.600,.859,.843),AQUA=vec3(.196,.796,.800),SKY=vec3(.451,.765,.933),
           TEAL=vec3(.105,.405,.505),LAKE=vec3(.130,.390,.580),BLUE=vec3(.185,.350,.700);

/* 첫 화면: 왼쪽은 맑게 비우고 오른쪽에 민트와 하늘빛 */
vec3 bgA(vec2 u){
  u.x=mix(u.x,1.-u.x,M.z);
  vec3 MINT=mix(mix(MINT,vec3(.700,.840,.965),M.x),vec3(.560,.880,.830),M.y),AQUA=mix(mix(AQUA,vec3(.400,.640,.940),M.x),vec3(.240,.830,.740),M.y),
       SKY=mix(mix(SKY,vec3(.520,.680,.950),M.x),vec3(.500,.870,.900),M.y);
  u+=.10*vec2(gn(vec3(u*1.3,t*.05)),gn(vec3(u*1.3+7.,t*.05)));
  vec3 c=mix(ICE,MINT,smoothstep(.15,1.05,u.x)*.75);
  c=mix(c,AQUA,blob(u,vec2(1.02,.10),vec2(.46,.52))*.80);
  c=mix(c,SKY,blob(u,vec2(.80,1.04),vec2(.48,.46))*.92);
  c=mix(c,MINT,blob(u,vec2(.10,-.10),vec2(.60,.36))*.75);
  return mix(c,vec3(1.),blob(u,vec2(.64,.48),vec2(.22,.34))*.55);
}
/* 다음 구간: 깊은 파랑에서 청록으로, 구체 뒤에서 빛이 번진다 */
vec3 bgB(vec2 u,vec2 c0){
  vec3 TEAL=mix(TEAL,vec3(.120,.330,.620),M.x),LAKE=mix(mix(LAKE,vec3(.140,.350,.640),M.x),vec3(.070,.400,.480),M.y),BLUE=mix(mix(BLUE,vec3(.170,.360,.740),M.x),vec3(.100,.420,.560),M.y);
  u+=.12*vec2(gn(vec3(u*1.2+3.,t*.05)),gn(vec3(u*1.2+11.,t*.05)));
  vec3 c=mix(TEAL,LAKE,smoothstep(.2,.9,u.y)*.8);
  c=mix(c,BLUE,blob(u,vec2(.30,1.08),vec2(.62,.50))*.92);
  c=mix(c,vec3(.075,.410,.470),blob(u,vec2(.15,-.05),vec2(.6,.42))*.8);
  c=mix(c,AQUA,(1.-.86*smoothstep(.42,.56,abs(c0.x-.5)))*blob(u,c0+(r.x<r.y?vec2(0.,.04):vec2(.04,-.28)),r.x<r.y?vec2(.60,.22):vec2(.33,.44))*.80);
  return mix(c,vec3(.86,.97,.97),(1.-.80*smoothstep(.42,.56,abs(c0.x-.5)))*blob(u,c0+vec2(.06,-.02),r.x<r.y?vec2(.40,.17):vec2(.21,.36))*.72);
}
vec3 env(vec3 d){
  float a=smoothstep(.55,.98,dot(d,normalize(vec3(-.5,.75,.45))));
  float b=smoothstep(.72,.99,dot(d,normalize(vec3(.85,-.15,.5))));
  float c=smoothstep(.60,1.,dot(d,normalize(vec3(.1,-.9,.35))));
  return vec3(1.)*a*1.5+vec3(.72,.97,.96)*b*1.2+vec3(.55,.80,1.)*c*.8;
}
/* 표면을 따라 흐르는 선. x 선, y 묶음, zw 선의 기울기 */
vec4 flow(vec3 n,float seed){
  vec3 q=n*.95+seed;
  float w=gn(q+vec3(0,t*.03,0));
  float f=dot(n,vec3(.26,.93,.26))*1.12+w*.88+.07*gn(n*2.4+seed*2.);
  float s=f*34.,fw=max(fwidth(s),1e-4);
  float ph=fract(s)-.5,id=floor(s);
  float hw=min(.17,fw*1.5*px);
  float ln=1.-smoothstep(hw,hw+fw*1.2,abs(ph));
  ln=mix(ln,.36,smoothstep(.45,1.,fw));
  float along=atan(n.z,n.x);
  float cut=gn(vec3(cos(along)*1.5,sin(along)*1.5,id*.43+seed));
  float grp=smoothstep(-.10,.06,gn(n*1.5+seed*3.+4.)+.10)*smoothstep(-.20,-.12,cut);
  vec2 gr=vec2(dFdx(s),dFdy(s));
  return vec4(ln*grp,grp,normalize(gr+1e-5)*sin(ph*6.2831)*grp);
}
/* 맞물린 판. 판마다 크기와 기울기가 달라 빛이 다르게 맺힌다 */
vec4 plate(vec3 n){
  const float N=22.;
  float v=asin(clamp(n.y,-1.,1.))/3.14159*N,row=floor(v),lon=atan(n.z,n.x)/6.28318+.5,cl=max(cos((row+.5)/N*3.14159),.05);
  float a=h2(uvec3(uint(row+40.),3u,7u)),cells=max(2.,floor(cl*(8.+a*10.))),x=fract(lon+a)*cells,id=floor(x),fx=x-id,fy=v-row;
  float b=h2(uvec3(uint(row+40.),uint(id),11u)),e=h2(uvec3(uint(row+40.),uint(id),29u)),cut=.25+.5*b,half0=step(cut,fx);
  float ex=min(abs(fx-cut),min(fx,1.-fx))/cells*6.283*cl,ey=min(fy,1.-fy)/N*3.1416,px1=1.3/(S.z*r.y);
  float c=h2(uvec3(uint(row+40.),uint(id)*2u+uint(half0),53u)),pole=smoothstep(.16,.42,cl);
  float edge=(1.-smoothstep(px1*.5,px1*1.8,ey))*step(.35,a)+(1.-smoothstep(px1*.5,px1*1.8,ex))*step(.25,c);
  float lit=smoothstep(.74,.96,c+.08*sin(t*.6+e*20.));
  return vec4(max(min(edge,1.)*.55,lit*.50)*pole,pole,(c-.5)*1.5*pole,(e-.5)*1.5*pole);
}
/* 점으로 찍은 지구 */
vec4 dots(vec3 n){
  float v=asin(clamp(n.y,-1.,1.))/3.14159*38.,row=floor(v),la=(row+.5)/38.*3.14159,cells=max(3.,floor(cos(la)*76.)),x=(atan(n.z,n.x)/6.28318+.5)*cells,id=floor(x);
  float lo=((id+.5)/cells-.5)*6.28318;vec3 q=vec3(cos(la)*cos(lo),sin(la),cos(la)*sin(lo));
  float land=smoothstep(-.06,.10,gn(q*1.9+5.)+.35*gn(q*4.3+2.)),rr=mix(.010,.030,land)*(1.+.25*sin(t*.8+lo*3.+la*4.)),px1=1.5/(S.z*r.y);
  return vec4((1.-smoothstep(rr-px1,rr+px1,length(n-q)))*mix(.45,1.,land),land,0.,0.);
}
vec4 skin(vec3 n){
  if(Q<=.001)return flow(n,1.7);
  if(Q<1.)return mix(flow(n,1.7),plate(n),smoothstep(0.,1.,Q));
  return mix(plate(n),dots(n),smoothstep(1.,2.,Q));
}
vec3 scene(vec2 u,bool deep){
  float as=r.x/r.y;
  vec2 p=(u-.5)*vec2(as,1.);
  float k=K;
  vec2 c=S.xy+m*.028,c0=c/vec2(as,1.)+.5;
  vec2 d=(p-c)/S.z;float l=length(d);
  vec3 bg=deep?bgB(u,c0):bgA(u);
  vec3 halo=deep?vec3(.70,.95,.96):vec3(1.);
  bg=mix(bg,halo,(deep?.46*(1.-.85*smoothstep(.42,.56,abs(c0.x-.5))):.36)*exp(-max(l-1.,0.)*(deep?4.2:5.2))*smoothstep(.90,1.02,l)*k);
  if(l>=1.)return bg;
  float z=sqrt(1.-l*l),aa=1.-smoothstep(1.-3./(S.z*r.y),1.,l);
  mat3 R=ry(S.w+m.x*.42)*rx(.34-m.y*.30);
  vec3 n=vec3(d,z),nb=vec3(d*.97,-z);
  vec2 lens=u-(d*pow(l,3.)*.34*S.z)/vec2(as,1.);
  vec3 g=deep?bgB(lens,c0):bgA(lens);
  g=mix(g,deep?vec3(.80,.95,.97):vec3(.97,1.,1.),.10+.16*smoothstep(.9,.1,length(d-vec2(.14,-.08))));
  vec4 F=skin(R*n),Bk=skin(R*nb)*(1.-.75*smoothstep(0.,1.,Q)*(1.-smoothstep(1.,2.,Q)));
  /* 마우스 가까이의 표면은 더 또렷하고 밝다 */
  float near=G*exp(-dot(p-H.xy,p-H.xy)/(S.z*S.z*.16));
  vec3 ink=deep?vec3(.10,.30,.60):vec3(.12,.36,.68);
  vec3 ink2=deep?vec3(.16,.60,.70):vec3(.10,.66,.72);
  float lit=.5+.5*dot(n,normalize(vec3(-.45,.7,.5)));
  g=mix(g,mix(ink2,vec3(1.),.25),Bk.x*.34*k);
  vec3 bn=normalize(n+vec3(F.zw,0.)*.55);
  vec3 rf=reflect(vec3(0,0,-1),bn);
  vec3 line=mix(ink,ink2,smoothstep(.2,.9,lit+.35*gn(n*2.+9.)));
  g=mix(g,line,F.x*mix(.92,.62,lit)*k);
  vec3 hi=env(rf);
  g+=hi*F.x*.62*k;
  g=mix(g,mix(g,vec3(.86,1.,1.),.55),near*(.35+.65*F.x)*k);
  g+=env(reflect(vec3(0,0,-1),n))*.07*k;
  float fr=pow(1.-z,2.6);
  g=mix(g,deep?vec3(.78,.95,.98):vec3(1.),fr*.62*k);
  g=mix(g,ink2,smoothstep(.93,.995,l)*(1.-smoothstep(.985,1.,l))*.40*k);
  return mix(bg,g,aa);
}
/* 글자 안쪽이 양수인 거리. 확대 중심은 Enter 뒤의 점 */
float glyph(vec2 p){
  vec2 c=vec2(0.,T.x)+D.xy*T.y,q=((p-c)/T.z+c-vec2(0.,T.x))/T.y;
  float o=length(q-D.xy);if(o<D.z*1.5)return (D.z-o)*T.y*T.z;
  vec2 a=abs(q)-vec2(.5,ratio*.5);
  float s=max(a.x,a.y)>0.?-D.w:texture(txt,vec2(q.x+.5,.5-q.y/ratio)).r*D.w;
  return s*T.y*T.z;
}
void main(){
  vec2 u=gl_FragCoord.xy/r;float as=r.x/r.y;
  vec2 w=vec2(u.x*as,u.y);
  /* 구체 중심에서 원이 퍼지고, 그 뒤로 물결이 따라온다 */
  vec2 rd=(u-.5)*vec2(as,1.)-S.xy-m*.028;float L=length(rd);vec2 dir=rd/max(L,1e-4);
  float e=ring+wave*(.030*gn(vec3(dir*1.3,t*.15))+.006*gn(vec3(dir*3.2,t*.2+3.)));
  float d=e-L;
  vec2 v=u;float crest=0.,band=0.;
  /* 마우스가 지나간 자리는 물처럼 밀렸다가 돌아온다 */
  vec2 hp=(u-.5)*vec2(as,1.)-H.xy;float hd=dot(hp,hp),push=exp(-hd*8.);
  vec2 drag=H.zw*push+normalize(hp+1e-5)*sin(sqrt(hd)*42.-t*5.)*exp(-hd*22.)*length(H.zw)*.16;
  v-=drag/vec2(as,1.);
  if(wave>.001){
    float train=exp(-abs(d)*(d>0.?3.6:13.))*wave;
    crest=sin(d*38.+1.3*gn(vec3(dir*1.6,d*1.5+t*.08))+1.2)*train;
    band=exp(-d*d*(d>0.?26.:150.))*wave;
    v+=dir*(crest*.034+gn(vec3(dir*1.8,d*2.-t*.06))*.05*band)/vec2(as,1.);
  }
  vec3 col;
  if(T.y>0.){
    vec2 p=(v-.5)*vec2(as,1.);
    float e1=1.5/r.y,g0=glyph(p);
    vec2 gr=vec2(glyph(p+vec2(e1,0.))-glyph(p-vec2(e1,0.)),glyph(p+vec2(0.,e1))-glyph(p-vec2(0.,e1)))/(2.*e1);
    float soft=.75/r.y,on=smoothstep(-soft,soft,g0);
    float rim=.010*min(T.z,4.);
    float shown=smoothstep(0.,1.,(T.w*1.5-(u.x*.8+.1*gn(vec3(p*3.,2.))))*3.);
    vec3 back=bgB(u,vec2(.80,-.30));
    back=mix(back,vec3(.80,.97,.98),exp(min(g0,0.)*9.)*.10*shown);
    vec2 bend=gr*exp(-max(g0,0.)/rim)*.026/max(1.,T.z*.4)/vec2(as,1.);
    col=back;
    if(on>0.){
      vec3 inside=scene(u-bend,false);
      inside=mix(inside,vec3(1.),.52/max(1.,T.z*.5));
      inside+=exp(-max(g0,0.)/(rim*.45))*(.12*max(0.,dot(gr,vec2(.5,-.8)))-.09*max(0.,dot(gr,vec2(-.5,.8))))*vec3(.8,1.,1.);
      col=mix(back,inside,on*shown);
    }
  }else if(d<=0.)col=scene(v,false);
  else{
    float q=u.y-seam.x+.10*seam.y*gn(vec3(u.x*2.2,u.y*1.4,t*.05));
    float k=mix(1.-seam.z,seam.z,smoothstep(-seam.y,seam.y,q));
    col=k<.003?scene(v,false):k>.997?scene(v,true):mix(scene(v,false),scene(v,true),k);
  }
  col=mix(col,vec3(.88,.98,.99),exp(-abs(d)*95.)*wave*.50);
  col+=vec3(.80,.98,1.)*(smoothstep(.10,.95,crest)*.26-smoothstep(.10,.95,-crest)*.07);
  col=mix(col,vec3(.40,.83,.86),band*.12);
  float dk=1.-smoothstep(.30,.62,dot(col,vec3(.3,.5,.2)));
  col=mix(col,mix(vec3(.93,1.,1.),vec3(.12,.46,.66),dk),G*exp(-hd*7.)*mix(.30,.34,dk));
  uvec3 gp=uvec3(uvec2(gl_FragCoord.xy/px),uint(t*10.));
  float g=h2(gp)+h2(gp+uvec3(0,0,9973))-1.;
  col+=g*grain*(.6+.4*dot(col,vec3(.33)));
  o=vec4(col,1.);
}`;

export function start(box, state, makeTitle) {
  const cv = document.createElement('canvas');
  const gl = cv.getContext('webgl2', { antialias: false, alpha: false, powerPreference: 'high-performance' });
  if (!gl) return null;
  const mk = (k, src) => { const s = gl.createShader(k); gl.shaderSource(s, src); gl.compileShader(s); if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) console.error(gl.getShaderInfoLog(s)); return s; };
  const pr = gl.createProgram();
  gl.attachShader(pr, mk(gl.VERTEX_SHADER, VS)); gl.attachShader(pr, mk(gl.FRAGMENT_SHADER, FS));
  gl.bindAttribLocation(pr, 0, 'p'); gl.linkProgram(pr);
  if (!gl.getProgramParameter(pr, gl.LINK_STATUS)) return null;
  gl.useProgram(pr); gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
  gl.enableVertexAttribArray(0); gl.vertexAttribPointer(0, 2, gl.FLOAT, false, 0, 0);
  const U = Object.fromEntries(['r', 'm', 't', 'ring', 'wave', 'grain', 'px', 'S', 'K', 'T', 'D', 'ratio', 'seam', 'Q', 'M', 'H', 'G'].map(k => [k, gl.getUniformLocation(pr, k)]));

  const still = matchMedia('(prefers-reduced-motion: reduce)');
  let q = innerWidth < 768 ? 1.25 : 1.5, last = 0, slow = 0, n = 0, mx = 0, my = 0, gx = 0, gy = 0, clock = 12;
  let hx = 0, hy = 0, vx = 0, vy = 0, seen = 0, seenTo = 0;
  const size = () => {
    const k = Math.min(devicePixelRatio || 1, q);
    cv.width = Math.round(box.clientWidth * k); cv.height = Math.round(box.clientHeight * k);
    gl.viewport(0, 0, cv.width, cv.height); gl.uniform2f(U.r, cv.width, cv.height); gl.uniform1f(U.px, Math.max(1, k));
  };
  /* 글자는 글꼴을 받은 뒤에 올린다 */
  let word = null, stacked = null, born = 0;
  const letter = () => {
    const v = innerWidth / innerHeight < .9; if (v === stacked) return; stacked = v;
    makeTitle(v).then(g => {
      if (v !== stacked) return;
      gl.bindTexture(gl.TEXTURE_2D, word?.tex || (g.tex = gl.createTexture())); g.tex ||= word.tex;
      gl.texImage2D(gl.TEXTURE_2D, 0, gl.R16F, g.w, g.h, 0, gl.RED, gl.FLOAT, g.data);
      for (const k of [gl.TEXTURE_WRAP_S, gl.TEXTURE_WRAP_T]) gl.texParameteri(gl.TEXTURE_2D, k, gl.CLAMP_TO_EDGE);
      for (const k of [gl.TEXTURE_MIN_FILTER, gl.TEXTURE_MAG_FILTER]) gl.texParameteri(gl.TEXTURE_2D, k, gl.LINEAR);
      word = g; born ||= clock;
    });
  };
  box.append(cv); size(); new ResizeObserver(size).observe(box);
  if (matchMedia('(hover:hover)').matches) addEventListener('pointermove', e => { gx = e.clientX / innerWidth * 2 - 1; gy = 1 - e.clientY / innerHeight * 2; if (!seenTo) { hx = gx; hy = gy; } seenTo = 1; }, { passive: true }), document.documentElement.addEventListener('pointerleave', () => { seenTo = 0; });

  if (makeTitle) { letter(); addEventListener('resize', letter); }

  const frame = now => {
    const dt = Math.min(now - last, 100); last = now;
    if (!still.matches) { clock += dt / 1000; mx += (gx - mx) * .04; my += (gy - my) * .04;
      const f = 1 - Math.pow(.0015, dt / 1000), px = hx, py = hy; hx += (gx - hx) * f; hy += (gy - hy) * f; seen += (seenTo - seen) * f * .6;
      const lim = v => Math.max(-.034, Math.min(.034, v)), w = innerWidth / innerHeight / 2;
      vx += (lim((hx - px) * w * 260 / Math.max(dt, 8)) - vx) * .12; vy += (lim((hy - py) * .5 * 260 / Math.max(dt, 8)) - vy) * .12; }
    /* 느린 기기에서는 해상도를 낮춘다 */
    if (++n > 30) { slow = dt > 26 ? slow + 1 : Math.max(0, slow - 1); if (slow > 40 && q > .7) { q -= .25; slow = 0; size(); } }
    const s = state(still.matches ? 1 : 1 - Math.pow(.0012, dt / 1000));
    const as = cv.width / cv.height, open = s.open ?? 1, P = [...s.S];
    if (open < 1) {
      /* Enter 뒤의 점이 화면을 다 덮을 때까지 확대한다. 구체는 그 점 안에서 나타난다 */
      const wd = word ? (stacked ? Math.min(as * 1.02, .62 / word.ratio) : Math.min(as * .90, 1.9)) : 1, cy = stacked ? .07 : .03;
      const D = word ? word.dot : [0, 0, .01], cx = D[0] * wd, dy = cy + D[1] * wd;
      const full = Math.hypot(as / 2 + Math.abs(cx), .5 + Math.abs(dy)) / (D[2] * wd) * 1.06;
      P[0] = cx + (P[0] - cx) * s.settle; P[1] = dy + (P[1] - dy) * s.settle;
      gl.uniform4f(U.T, cy, wd, Math.pow(full, open), word ? Math.min(1, (clock - born) / 1.5) : 0);
      gl.uniform4f(U.D, ...D, word ? word.spread : .02); gl.uniform1f(U.ratio, word ? word.ratio : 1);
    } else gl.uniform4f(U.T, 0, 0, 1, 1);
    const far = Math.hypot(as / 2 + Math.abs(P[0]), .5 + Math.abs(P[1]));
    gl.uniform1f(U.t, clock); gl.uniform2f(U.m, mx, my); gl.uniform1f(U.grain, .04);
    gl.uniform1f(U.ring, -.10 + (far + .22) * s.ring); gl.uniform1f(U.wave, still.matches ? 0 : s.wave); gl.uniform3f(U.seam, ...s.seam);
    gl.uniform4f(U.S, P[0], P[1], P[2], P[3] + clock * .035); gl.uniform1f(U.K, s.K); gl.uniform1f(U.Q, s.Q || 0); gl.uniform3f(U.M, ...(s.M || [0, 0, 0]));
    gl.uniform4f(U.H, hx * as / 2, hy / 2, vx, vy); gl.uniform1f(U.G, seen);
    gl.drawArrays(gl.TRIANGLES, 0, 3);
    requestAnimationFrame(frame);
  };
  requestAnimationFrame(frame);
  return cv;
}
