import{C as i}from"./CKMh4BCZ.js";import{h as m,f as l,d as p,u,w as g,b as d,c as _,e as h,g as s,a as f,o as a}from"./CAhjS721.js";import{g as w}from"./Cx0ELOmO.js";const y=`
  ... on NewsListRecord {
    title
    headline {
      title
      author {
        name
      }
      date
      slug
      excerpt
      coverImage {
        responsiveImage(imgixParams: { fit: crop, auto: format }) {
          base64
          src
          width
          height
          alt
          title
        }
        url
      }
    }
    listTitle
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
    prevPage
    nextPage
  }
`,k=w({name:"newsPage",fragments:[m,l],blocks:[y]}),x={class:"news"},Q=p({__name:"news",async setup(P){let e,t;const{locale:o}=u(),{head:n,components:r}=([e,t]=g(()=>f({query:k,key:"news"})),e=await e,t(),e);return d(()=>n.value),(v,C)=>{const c=i;return a(),_("section",x,[(a(),h(c,{components:s(r),key:s(o)},null,8,["components"]))])}}});export{Q as default};
