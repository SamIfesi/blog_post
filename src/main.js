import "./style.css";
const q = (s) => document.querySelector(s);

const form = q("form");
const titleInput = q("#title");
const bodyInput = q("#body");
const authorInput = q("#author");

form.addEventListener("submit", async (e) => {
  e.preventDefault();

  const url = "";
  const title = titleInput.value.trim();
  const body = bodyInput.value.trim();
  const author = authorInput.value.trim();

  if (!title || !body || !author) {
    alert("Please fill in all fields.");
    return;
  }
  try {
    const res = await fetch(url, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({ title, body, author }),
    });
    if (!res.ok) {
      throw new Error("Network response was not ok");
    }
    const data = await res.json();
    if (data.success) {
      alert("Blog post submitted successfully!");
      form.reset();
    } else {
      alert("Error submitting blog post.");
    }
  } catch (error) {
    console.error("Error occurred while posting your blog:", error);
    return;
  }
});
