import{f as C,h as L,d as T,j as B,w as F,b as S,k as q,l as E,m as M,c as s,n as d,F as y,v as k,g as n,a as Q,o as r,t as D,x as z,a0 as H,a1 as I,q as P,B as v,S as V,aa as $,Q as o,ab as j,ac as A,z as G,ad as J,G as O}from"./CAhjS721.js";import K from"./_VPdIXP7.js";import U from"./CX1y20xj.js";import{g as W}from"./Cx0ELOmO.js";import{c as X}from"./k8QoyG-s.js";const Y=`
  category {
    slug
    name
    content {
      value
      links {
        __typename
        ... on LinkRecord {
          id
          name
          url
        }
        ... on NavigationRecord {
          id
          name
          link {
            __typename
          }
          query
        }
      }
      blocks {
        __typename
        ... on ComplexEditorRecord {
          id
          title
          content {
            value
            blocks {
              id
              __typename
              colgroup
              table
              direction
            }
          }
        }
        ... on TableRecord {
          id
          direction
          colgroup
          table
        }
      }
    }
  }
`,Z=W({name:"policy",fragments:[C,L],append:[Y]}),ee={class:"policy"},ae={class:"header-container"},te={class:"policy-content"},oe={class:"side-bar"},se=["onClick"],ne={class:"policy-content-article"},re=T({__name:"policy",async setup(le){let l,_;const f=B(),{data:g,head:h}=([l,_]=F(()=>Q({query:Z,key:"policy"})),l=await l,_(),l);S(()=>h.value);const c=q(()=>{var e,t;return(t=(e=g.value)==null?void 0:e.page)==null?void 0:t.category}),i=E(),b=e=>{$(()=>{i.value=e.slug})},R=({record:e})=>e.__typename==="ComplexEditorRecord"?o("div",{class:"mb-5"},[o(K,e)]):e.__typename==="TableRecord"?o(U,e):o("div",{},[o("p",{},"Don't know how to render a block!"),o("pre",{},JSON.stringify(e,null,2))]),N=(e,t,a)=>o(e,{class:{h2:"h3 mb-16",h3:"h5 mb-16 mt-40",p:"body5 mb-16"}[e]},a),w=[v(j,({adapter:{renderNode:e},node:t,key:a})=>o("div",{class:"mt-48",innerHTML:t.code})),v(A,({adapter:{renderNode:e},node:t,children:a,key:u})=>{var p,m;return o("a",{href:t.url,rel:"nofollow",target:((m=(p=t==null?void 0:t.meta)==null?void 0:p[0])==null?void 0:m.value)||"_blank"},a)}),...X],x=({record:e,children:t,transformedMeta:a})=>{switch(e.__typename){case"LinkRecord":return o("a",{...a,href:e.url,rel:"nofollow"},t);case"NavigationRecord":return o(J,{class:"link",to:`${G(e)}`,rel:"nofollow"},t);default:return null}};return M(()=>{var t;const e=c.value.find(a=>a.slug===f.query.type);i.value=(t=e??c.value[0])==null?void 0:t.slug}),(e,t)=>(r(),s("div",ee,[d("section",ae,[d("div",te,[d("ul",oe,[(r(!0),s(y,null,k(n(c),(a,u)=>(r(),s("li",{key:u,class:D(["side-bar-item","title2",n(i)===a.slug?"active":""]),onClick:p=>b(a)},z(a.name),11,se))),128))]),d("div",ne,[(r(!0),s(y,null,k(n(c),a=>H((r(),s("div",{class:"article-content",key:a.slug},[P(n(V),{data:a==null?void 0:a.content,"render-block":R,renderNode:N,customNodeRules:w,renderLinkToRecord:x},null,8,["data"])])),[[I,n(i)===a.slug]])),128))])])])]))}}),_e=O(re,[["__scopeId","data-v-f3e8e3ad"]]);export{_e as default};
