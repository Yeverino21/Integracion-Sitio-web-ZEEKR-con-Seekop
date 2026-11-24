import{T as a,ay as i}from"./CAhjS721.js";const y=({name:n,fragments:$=[],append:o=[],blocks:e=[]})=>{const t=e!=null&&e.length?`
    components {
      __typename
      ${e==null?void 0:e.join(`
`)}
    }
  `:"";return`
    query PageQuery($locale: SiteLocale!) {
      page: ${n}(locale: $locale) {
        seo: _seoMetaTags {
          ${a}
        }
        ${(o==null?void 0:o.join(`
`))??""}
        ${t}
      }
      ${($==null?void 0:$.join(`
`))??""}
      ${i}
    }
  `},r=({name:n,fragments:$=[],append:o=[],blocks:e=[],filter:t="locale: $locale"})=>{const u=e!=null&&e.length?`
    components {
      __typename
      ${e==null?void 0:e.join(`
`)}
    }
  `:"";return`
    query PageQuery($locale: SiteLocale!, $slug: String!) {
      page: ${n}(${t}) {
        seo: _seoMetaTags {
          ${a}
        }
        ${(o==null?void 0:o.join(`
`))??""}
        ${u}
      }
      ${($==null?void 0:$.join(`
`))??""}
      ${i}
    }
  `};export{r as a,y as g};
