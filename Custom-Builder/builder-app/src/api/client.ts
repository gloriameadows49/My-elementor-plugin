export async function savePage(postId: number, data: any) {

  return fetch('/wp-json/custom-builder/v1/page', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-WP-Nonce': (window as any).cbNonce
    },
    body: JSON.stringify({
      post_id: postId,
      data
    })
  });
}

export async function loadPage(postId: number) {

  const res = await fetch(
    `/wp-json/custom-builder/v1/page?post_id=${postId}`
  );

  return res.json();
}