import { useState } from "react";
import { LogIn, UserPlus, X } from "lucide-react";

import { loginCustomer, signupCustomer } from "../api/authApi.js";

export default function AuthModal({ initialMode = "login", onClose, onSuccess }) {
  const [mode, setMode] = useState(initialMode);
  const [form, setForm] = useState({
    username: "",
    telephone: "",
    email: "",
    password: "",
    address: "",
  });
  const [status, setStatus] = useState({ type: "", message: "" });
  const [submitting, setSubmitting] = useState(false);
  const isSignup = mode === "signup";

  function updateField(event) {
    const { name, value } = event.target;
    setForm((current) => ({ ...current, [name]: value }));
  }

  async function handleSubmit(event) {
    event.preventDefault();
    setSubmitting(true);
    setStatus({ type: "", message: "" });

    try {
      const result = isSignup
        ? await signupCustomer(form)
        : await loginCustomer(form);

      setStatus({
        type: "success",
        message: isSignup
          ? "Account created and saved to dashboard users."
          : "Login successful.",
      });
      onSuccess?.(result.data);
    } catch (error) {
      setStatus({
        type: "error",
        message: error.message,
      });
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <div className="fixed inset-0 z-[90]" role="dialog" aria-modal="true">
      <button
        aria-label="Close login form"
        className="absolute inset-0 h-full w-full bg-black/55 backdrop-blur-sm"
        onClick={onClose}
        type="button"
      />

      <div className="absolute left-1/2 top-1/2 w-[min(92vw,480px)] -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-[color:var(--shop-border)] bg-[color:var(--shop-card)] p-5 text-[color:var(--shop-ink)] shadow-2xl sm:p-6">
        <div className="mb-5 flex items-start justify-between gap-4">
          <div>
            <p className="text-xs font-extrabold uppercase tracking-widest text-[color:var(--shop-accent)]">
              Customer account
            </p>
            <h2 className="mt-1 text-2xl font-black">
              {isSignup ? "Create account" : "Welcome back"}
            </h2>
          </div>
          <button
            aria-label="Close"
            className="flex h-9 w-9 items-center justify-center rounded-xl border border-[color:var(--shop-border)] bg-[color:var(--shop-surface)]"
            onClick={onClose}
            type="button"
          >
            <X size={18} />
          </button>
        </div>

        <div className="mb-5 grid grid-cols-2 gap-2 rounded-xl border border-[color:var(--shop-border)] bg-[color:var(--shop-surface)] p-1">
          <button
            className={`inline-flex items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-sm font-bold transition ${
              !isSignup
                ? "bg-[color:var(--shop-ink)] text-[color:var(--shop-card)]"
                : "text-[color:var(--shop-ink-mid)]"
            }`}
            onClick={() => {
              setMode("login");
              setStatus({ type: "", message: "" });
            }}
            type="button"
          >
            <LogIn size={16} />
            Login
          </button>
          <button
            className={`inline-flex items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-sm font-bold transition ${
              isSignup
                ? "bg-[color:var(--shop-ink)] text-[color:var(--shop-card)]"
                : "text-[color:var(--shop-ink-mid)]"
            }`}
            onClick={() => {
              setMode("signup");
              setStatus({ type: "", message: "" });
            }}
            type="button"
          >
            <UserPlus size={16} />
            Sign Up
          </button>
        </div>

        <form className="space-y-3" onSubmit={handleSubmit}>
          {isSignup && (
            <>
              <input
                className="auth-field"
                name="username"
                onChange={updateField}
                placeholder="Full name"
                required
                value={form.username}
              />
              <input
                className="auth-field"
                name="telephone"
                onChange={updateField}
                placeholder="Telephone"
                value={form.telephone}
              />
            </>
          )}

          <input
            className="auth-field"
            name="email"
            onChange={updateField}
            placeholder="Email address"
            required
            type="email"
            value={form.email}
          />
          <input
            className="auth-field"
            name="password"
            onChange={updateField}
            placeholder="Password"
            required
            type="password"
            value={form.password}
          />

          {isSignup && (
            <textarea
              className="auth-field min-h-24 resize-y"
              name="address"
              onChange={updateField}
              placeholder="Address"
              value={form.address}
            />
          )}

          {status.message && (
            <p
              className={`rounded-xl border px-3 py-2 text-sm ${
                status.type === "success"
                  ? "border-emerald-200 bg-emerald-50 text-emerald-700"
                  : "border-red-200 bg-red-50 text-red-700"
              }`}
            >
              {status.message}
            </p>
          )}

          <button
            className="w-full rounded-xl bg-[color:var(--shop-accent)] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[color:var(--shop-accent-hover)] disabled:cursor-wait disabled:opacity-70"
            disabled={submitting}
            type="submit"
          >
            {submitting ? "Please wait..." : isSignup ? "Create account" : "Login"}
          </button>
        </form>
      </div>
    </div>
  );
}
