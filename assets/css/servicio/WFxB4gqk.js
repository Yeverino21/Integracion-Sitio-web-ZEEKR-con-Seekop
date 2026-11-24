import{C as l}from"./CKMh4BCZ.js";import{r as o,h as m,f as p,d as u,u as d,w as _,a as k,b as f,c as g,o as s,e as B,g as n}from"./CAhjS721.js";import{g as b}from"./Cx0ELOmO.js";import{c as h}from"./DdWKMLPK.js";import{c as y}from"./DoBtASFH.js";import{s as C}from"./IFwduua0.js";const x=`
  ... on ZeekrRecord {
    logo {
      ${o}
    }
    items {
      title
      description
    }
  }
`,v=`
  ... on BriefBlogRecord {
    title
    titleFontSize
    titleColor {
      hex
    }
    descriptionColor {
      hex
    }
    description {
      value
    }
    background {
      __typename
      ${o}
    }
    backgroundColor {
      hex
    }
  }
`,w=`
  ... on Carousel2Record {
    title
    description
    slides {
      title
      description
      image {
        ${o}
      }
    }
  }
`,F=b({name:"about",fragments:[m,p],blocks:[x,h,y,v,w,C]}),Q={class:"about"},H=u({__name:"about",async setup(R){let e,t;const{locale:r}=d(),{head:a,components:c}=([e,t]=_(()=>k({query:F,key:"about"})),e=await e,t(),e);return f(()=>a.value),(Z,$)=>{const i=l;return s(),g("section",Q,[(s(),B(i,{components:n(c),key:n(r)},null,8,["components"]))])}}});export{H as default};
