const o=`
  ... on FaqRecord {
    title
    backgroundColor {
      hex
    }
    fontColor {
      hex
    }
    items {
      title
      content {
        question
        answer {
          value
        }
      }
    }
  }
`;export{o as f};
