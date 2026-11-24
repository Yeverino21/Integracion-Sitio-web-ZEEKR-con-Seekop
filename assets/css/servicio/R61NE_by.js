import{C as c}from"./CKMh4BCZ.js";import{h as i,f as m,d as g,u,w as p,b as d,c as _,e as h,g as a,a as f,o}from"./CAhjS721.js";import{g as b}from"./Cx0ELOmO.js";const x=`
  ... on BlogsListRecord {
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
      category {
        title
        value
        slug
      }
      externalLink
      excerpt
      date
      slug
      coverImage {
        responsiveImage(imgixParams: { fit: crop, ar: "565:318", auto: format }) {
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
`,y=b({name:"blogsPage",fragments:[i,m],blocks:[x]}),k={class:"news"},L=g({__name:"blogs",async setup(v){let e,t;const{locale:s}=u(),{head:n,components:r}=([e,t]=p(()=>f({query:y,key:"blogs"})),e=await e,t(),e);return d(()=>n.value),(P,w)=>{const l=c;return o(),_("section",k,[(o(),h(l,{components:a(r),key:a(s)},null,8,["components"]))])}}});export{L as default};
