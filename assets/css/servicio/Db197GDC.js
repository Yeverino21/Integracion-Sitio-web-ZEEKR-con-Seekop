import{C as m}from"./C22oRpI_.js";import{X as s,h as u,f as l,d as p,u as d,w as _,b as f,W as g,c as y,e as h,g as n,a as b,o as a}from"./BzbDhCb8.js";import{g as k}from"./8fKxuWPC.js";import{c as P}from"./BhE6fYb9.js";const C=`
  ... on InterestFormWithSectionTwoRecord {
    customerTypes
    models
    customerType
    firstName
    lastName
    dialingCode
    defaultSelectedDialingCode
    phoneNumber
    phoneNumberPattern
    email
    postcode
    postcodePattern
    preferredModel
    descriptions
    consentEmail
    consentPhoneNumber
    companyCode
    consentPrivacyPolicy {
      value
      links {
        __typename
        ... on NavigationRecord {
          id
          name
          link {
            __typename
          }
        }
      }
    }
    requiredErrorMessage
    formatErrorMessage
    submitButton
    submitSuccessMessage
    submitErrorMessage
    submitSuccessPopup {
      ${s}
    }
    submitErrorPopup {
      ${s}
    }
    withSectionTwo
    titleOfSectionTwo
    cityOrArea
    store
  }
`,w=k({name:"contact",fragments:[u,l],blocks:[P,C]}),E={class:"contact"},x=p({__name:"contact",async setup(v){let e,o;const{locale:r}=d(),{head:c,components:t}=([e,o]=_(()=>b({query:w,key:"contact"})),e=await e,o(),e);return f(()=>c.value),t.value.length<=0&&g({statusCode:404,statusMessage:"Page not found"}),(B,M)=>{const i=m;return a(),y("section",E,[(a(),h(i,{components:n(t),key:n(r)},null,8,["components"]))])}}});export{x as default};
