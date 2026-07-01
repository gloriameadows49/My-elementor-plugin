import React from 'react';

export function WidgetRenderer({ node }: any) {

  switch (node.type) {

    case 'heading':
      return <h2>{node.settings.text}</h2>;

    case 'button':
      return <button>{node.settings.text}</button>;

    case 'image':
      return <img src={node.settings.url} />;

    default:
      return null;
  }
}