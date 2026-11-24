import{r as t,V as e,Y as o}from"./CAhjS721.js";const n=`
  ... on AlternateRecord {
    title
    cards {
      image {
        ${t}
      }
      backgroundColor {
        hex
      }
      content {
        value
        blocks {
          __typename
          ... on ButtonRecord {
            id
            text
            theme
            link {
             ${e}
            }
          }
        }
      }
      extra {
        title
        buttons {
          ... on ButtonRecord {
            id
            text
            theme
            link {
             ${e}
            }
          }
        }
        firstPlaceholder
        firstOptions
        secondPlaceholder
        secondOptions
        thirdPlaceholder
        thirdOptions
      }
      alt
    }
  }
`,r=`
  ... on GridIntro1Record {
    title
    description
    slides {
      ${o}
    }
  }
`;export{n as a,r as g};
