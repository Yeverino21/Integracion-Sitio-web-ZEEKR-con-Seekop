import{g as i}from"./8fKxuWPC.js";import{Y as t,a6 as o,a7 as $,r as e,U as c,V as b,a8 as x,a9 as B,h as n,f as r,a3 as y}from"./BzbDhCb8.js";import{c as d}from"./GGDO5apq.js";const m=`
  ... on PerformanceRecord {
    title
    tagline
    description
    disclaimer
    content {
      value
    }
    slides {
      ${t}
    }
    ${o}
  }
`,s=`
  ... on QuoteRecord {
    text
    textColor {
      hex
    }
    backgroundColor {
      hex
    }
  }
`,h=`
  ... on MediaCarouselRecord {
    tagline
    title
    description
    fullDescription
    readMoreButton
    retractButton
    displaySlideLine
    backgroundColor {
      hex
    }
    slides {
      __typename
      ... on SlideRecord {
        ${t}
      }
      ... on VideoSlideRecord {
        ${$}
      }
    }
    button
    theme
    modal {
      title
      slides {
        ${t}
      }
    }
    ${o}
  }
`,a=`
  ... on GridIntroRecord {
    tagline
    title
    theme
    fontColor {
      hex
    }
    slides {
      ${t}
    }
    ${o}
  }
`,u=`
... on IntroRecord {
  title
  description
  background {
    ${e}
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
    ${c}
  }
  caption
}
`,p=`
  ... on CarShowRecord {
    title
    items {
      category
      image {
        ${e}
      }
      color {
        name
        primary {
          hex
        }
        secondary {
          hex
        }
      }
    }
  }
`,l=`
  ... on StickyNavigationRecord {
    name
    description
    menus {
      name
      componentId
    }
    buttons {
      ${c}
    }
  }
`,k=`
  ... on ComparisonRecord {
    ${o}
    title
    tagline
    items {
      tip
      title
      description
      params
    }
    downloadButton
    downloadFile {
      url
    }
    dimensionsLabel
    overall
    dimensionsImage {
      ${e}
    }
    dimensions {
      part
      name
      value
    }
    ${o}
  }
`,g=`
  ... on Carousel1Record {
    tagline
    title
    description
    slides {
      ${t}
    }
    button
    modal {
      title
      slides {
        ${t}
      }
    }
    ${o}
  }
`,R=`
  ... on SwiperBannerV1Record {
    bottomEntrance
    bottomEntranceColor {
      hex
    }
    bottomEntranceBackground {
      blue
      green
      red
      hex
    }
    bottomEntranceLink {
      ${b}
    }
    contentAlign
    slides {
      __typename
      ... on SlideRecord {
        title
        tag
        description
        titleColor {
          hex
        }
        descriptionColor {
          hex
        }
        image {
          ${e}
        }
        buttons {
          ${c}
        }
      }
      ... on VideoSlideRecord {
        title
        tag
        description
        titleColor {
          hex
        }
        descriptionColor {
          hex
        }
        video {
          ${x}
        }
        buttons {
          ${c}
        }
      }
    }
  }
`,C=`
  ... on ContentGridRecord {
    tagline
    title
    description
    slides {
      ${t}
    }
    button
    modal {
      title
      slides {
        ${t}
      }
    }
    ${o}
  }
`,f=`
  ... on CarShowV1Record {
    title
    description
    items {
      category
      tag
      image {
        ${e}
      }
      color {
        name
        primary {
          hex
        }
        secondary {
          hex
        }
      }
    }
    indicators {
      label
      unit
      description
    }
  }
`,v=`
  ... on InteractiveDisplayRecord {
    image {
      ${e}
    }
    withPadding
    points {
      mobile {
        xAxis
        yAxis
      }
      tablet {
        xAxis
        yAxis
      }
      desktop {
        xAxis
        yAxis
      }
      image {
        ${e}
      }
      detail {
        value
      }
    }
  }
`,S=`
  ... on CoverV1Record {
    title
    titleFontSize
    titleColor {
      hex
    }
    description
    descriptionColor {
      hex
    }
    background {
      __typename
      ${e}
      ${x}
    }
    backgroundColor {
      hex
    }
    buttons {
      ${c}
    }
    noPadding
  }
`,V=`
  ... on CarouselV1Record {
    tagline
    title
    description
    fullDescription
    readMoreButton
    retractButton
    displaySlideLine
    backgroundColor {
      hex
    }
    slides {
      __typename
      ... on SlideRecord {
        ${B}
      }
      ... on VideoSlideRecord {
        ${$}
      }
    }
    button
    theme
    modal {
      title
      slides {
        ${t}
      }
    }
    ${o}
  }
`,z=`
  ... on ComparisonV1Record {
    ${o}
    title
    tagline
    disclaimer
    items {
      tip
      title
      description
      params
      buttons {
        text
        theme
        link {
          __typename
          ... on LinkRecord {
            id
            name
            url
          }
          ... on NavigationRecord {
            name
            link {
              __typename
            }
            query
          }
        }
      }
    }
    downloadButton
    downloadFile {
      url
    }
    dimensionsLabel
    dimensions {
      overall
      image {
        ${e}
      }
      items {
        part
        name
        value
      }
    }
  }
`,F=`
  ... on ServiceV1Record {
    title
    theme
    inHome
    image {
      ${e}
    }
    autoPlay
    items {
      title
      description
      image {
        ${e}
      }
      link {
        ${b}
      }
    }
    button {
      ${c}
    }
    ${o}
  }
`,A=i({name:"zeekr001",fragments:[n,r,y],blocks:[m,s,h,a,u,p,d,l,k]}),I=i({name:"zeekr001-fr",fragments:[n,r],blocks:[m,s,g,a,u,p,d,l,k]}),L=i({name:"zeekrx",fragments:[n,r,y],blocks:[m,s,h,a,u,p,d,l,k]}),P=i({name:"zeekr009",fragments:[n,r],blocks:[m,s,g,a,u,p,d,l,k]}),D=i({name:"zeekr009-grand",fragments:[n,r],blocks:[m,s,g,a,u,p,d,l,k]}),E=i({name:"zeekr007",fragments:[n,r],blocks:[m,s,g,a,u,p,d,l,k]}),G=i({name:"zeekr7x",fragments:[n,r],blocks:[R,C,f,v,S,l,a,V,z,F,s]});export{A as a,E as b,D as c,P as d,G as e,L as f,I as z};
