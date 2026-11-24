import{C as l}from"./C22oRpI_.js";import{r as m,U as n,h as d,f as u,a3 as h,a4 as p,a5 as g,d as f,u as _,w as k,b as x,W as C,c as b,e as B,g as s,a as w,o as a}from"./BzbDhCb8.js";import{g as y}from"./8fKxuWPC.js";import{s as v}from"./Sm0-ddez.js";const F=`
  ... on VehicleModelRecord {
    theme
    sectionTitle
    backgroundColor {
      hex
    }
    vehicles {
      title
      description
      textColor {
        hex
      }
      image {
        ${m}
      }
      indicators {
        icon {
          url
        }
        label
        unit
        description
      }
      buttons {
        ${n}
      }
    }
  }
`,I=`
  ... on NewsRecord {
    title
    articles {
      title
      author {
        name
      }
      date
      slug
      coverImage {
        responsiveImage(imgixParams: { fit: crop, ar: "448:298", auto: format }) {
          base64
          src
          width
          height
          alt
          title
        }
      }
    }
    readMore
    button {
      ${n}
    }
    background {
      hex
    }
    itemBackground {
      hex
    }
  }
`,M=`
  ... on SloganRecord {
    text {
      value
    }
    backgroundColor {
      hex
    }
    fontSize
    fontColor {
      hex
    }
  }
`,P=y({name:"home",fragments:[d,u,h,p],append:[g],blocks:[v,F,I,M]}),Q={class:"home"},q=f({__name:"index",async setup(R){let e,o;const{locale:r}=_(),{head:c,components:t}=([e,o]=k(()=>w({query:P,key:"home"})),e=await e,o(),e);return x(()=>c.value),t.value.length<=0&&C({statusCode:404,statusMessage:"Page not found"}),(S,$)=>{const i=l;return a(),b("section",Q,[(a(),B(i,{components:s(t),key:s(r)},null,8,["components"]))])}}});export{q as default};
