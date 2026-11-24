import{C as c}from"./C22oRpI_.js";import{r as l,X as t,h as m,f as u,d,u as g,w as _,b as y,c as b,e as f,g as s,a as M,o as a}from"./BzbDhCb8.js";import{g as k}from"./8fKxuWPC.js";import{c as v}from"./BhE6fYb9.js";const h=`
  ... on ApplicationRequirementRecord {
    title
    image {
      ${l}
    }
    requirements {
      title
      content
    }
  }
`,z=`
  ... on ApplicationStepRecord {
    title
    steps {
      title
      subTitle
      content
    }
  }
`,B=`
  ... on ApplicationFormRecord {
    countryName
    title
    description
    company
    companyOversizeMessage
    city
    cityOversizeMessage
    brands
    brandsOversizeMessage
    contactPerson
    contactPersonOversizeMessage
    phoneNumber
    phoneNumberOversizeMessage
    jobTitle
    jobTitleOversizeMessage
    email
    emailOversizeMessage
    uploadDescription
    uploadCaption
    submitButton
    submitSuccessPopup {
      ${t}
    }
    submitErrorPopup {
      ${t}
    }
    formatErrorMessage
    requiredErrorMessage
    uploadEmptyErrorMessage
    uploadSizeErrorMessage
    uploadMaximumCountErrorMessage
  }
`,E=k({name:"partnerApplication",fragments:[m,u],blocks:[v,h,z,B]}),C={class:"partner-application"},S=d({__name:"partner-application",async setup(O){let e,o;const{locale:r}=g(),{head:n,components:i}=([e,o]=_(()=>M({query:E,key:"partner-application"})),e=await e,o(),e);return y(()=>n.value),(P,A)=>{const p=c;return a(),b("section",C,[(a(),f(p,{components:s(i),key:s(r)},null,8,["components"]))])}}});export{S as default};
