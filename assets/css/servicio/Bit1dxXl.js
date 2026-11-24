import{C as l}from"./CKMh4BCZ.js";import{r as c,h as d,d as u,u as m,w as p,b as y,c as f,e as _,g as o,a as h,o as a}from"./CAhjS721.js";import{g as T}from"./Cx0ELOmO.js";const g=`
  ... on DealerMapRecord {
    locationSelectorPlaceholder
    dealer {
      storeCode
      slug
      name
      cover {
        ${c}
      }
      isDetailPageReady
    }
    blockedDealer
    detailLocationListTitle
    detailContactUsTitle
    detailOpeningHoursTitle
    getDirections
    getLocationFailedTooltipText
    noResultsFound
    officialCenter
    partnerCenter
    storeListHeader
    suggestLocationListTitle
    mondayShort
    tuesdayShort
    wednesdayShort
    thursdayShort
    fridayShort
    saturdayShort
    sundayShort
    visitWebsiteText
    openDailyText
    open24HoursText
    summerTimeText
    winterTimeText
    exceptStatutoryHolidaysText
    storeListControlText
  }
`,x=T({name:"findDealer",fragments:[d],blocks:[g]}),C={class:"find-dealer"},b=u({__name:"find-dealer",async setup(S){let e,t;const{locale:s}=m(),{head:n,components:r}=([e,t]=p(()=>h({query:x,key:"find-dealer"})),e=await e,t(),e);return y(()=>n.value),(k,D)=>{const i=l;return a(),f("section",C,[(a(),_(i,{components:o(r),key:o(s)},null,8,["components"]))])}}});export{b as default};
