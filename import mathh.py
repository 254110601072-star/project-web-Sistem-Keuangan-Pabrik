import math
import matplotlib.pyplot as plt
 
def f(x):
    return 1 / x
 
a, b = 1.0, 2.0
eksak = math.log(2)
daftar_n = [4, 8, 16, 32, 64, 128]
 
print(f"Nilai eksak = {eksak:.12f}\n")
print(f"{'n':>4} {'h':>12} {'Riemann kiri':>18} {'Galat R':>14} "
      f"{'Trapesium':>18} {'Galat T':>14}")
 
hasil = []
for n in daftar_n:
    h = (b - a) / n
    # Riemann kiri: h * [f(a) + f(a+h) + ... + f(b-h)]
    kiri = h * sum(f(a + i*h) for i in range(n))
    # Trapesium gabungan
    trap = h * (0.5*f(a)
                + sum(f(a + i*h) for i in range(1, n))
                + 0.5*f(b))
    galat_kiri = abs(kiri - eksak)
    galat_trap = abs(trap - eksak)
    rel_kiri = 100 * galat_kiri / abs(eksak)
    rel_trap = 100 * galat_trap / abs(eksak)
    hasil.append((n, h, kiri, galat_kiri, trap, galat_trap,
                  rel_kiri, rel_trap))
    print(f"{n:4d} {h:12.8f} {kiri:18.12f} {galat_kiri:14.8e} "
          f"{trap:18.12f} {galat_trap:14.8e}")
 
print("\nGalat relatif (%)")
for n, h, kiri, gr, trap, gt, rr, rt in hasil:
    print(f"n={n:3d}: Riemann kiri={rr:.8f}%, trapesium={rt:.8f}%")
 
print("\nRasio galat saat n digandakan:")
for i in range(len(hasil) - 1):
    n1 = hasil[i][0]
    n2 = hasil[i + 1][0]
    rasio_R = hasil[i][3] / hasil[i + 1][3]
    rasio_T = hasil[i][5] / hasil[i + 1][5]
    print(f"{n1} -> {n2}: Riemann={rasio_R:.6f}, trapesium={rasio_T:.6f}")
 
# Grafik galat
ns = [baris[0] for baris in hasil]
galat_R = [baris[3] for baris in hasil]
galat_T = [baris[5] for baris in hasil]
plt.loglog(ns, galat_R, "o-", label="Riemann kiri")
plt.loglog(ns, galat_T, "s-", label="Trapesium gabungan")
plt.xlabel("Jumlah strip, n")
plt.ylabel("Galat mutlak")
plt.title(r"Galat untuk $\int_1^2 \frac{1}{x}\,dx$")
plt.grid(True, which="both")
plt.legend()
plt.tight_layout()
plt.savefig("grafik_galat.png", dpi=200)
plt.show()
