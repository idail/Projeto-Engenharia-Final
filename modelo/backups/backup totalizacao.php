<tbody>
                <?php
                $grupoAnterior = null;
                $subtotal = ["mao" => 0, "mat" => 0, "equip" => 0, "verba" => 0];
                foreach ($dados as $linha):
                    $grupoAtual = explode('.', $linha['referencia'])[0];
                    if ($grupoAtual !== $grupoAnterior && $grupoAnterior !== null):
                ?>
                        <tr style="background:#f2f2f2; font-weight:bold">
                            <td colspan="4">Total <?= $grupoAnterior ?></td>
                            <td><?= number_format($subtotal['mao'], 2, ',', '.') ?></td>
                            <td><?= number_format($subtotal['mat'], 2, ',', '.') ?></td>
                            <td><?= number_format($subtotal['equip'], 2, ',', '.') ?></td>
                            <td><?= number_format($subtotal['verba'], 2, ',', '.') ?></td>
                        </tr>
                    <?php
                        $subtotal = ["mao" => 0, "mat" => 0, "equip" => 0, "verba" => 0];
                    endif;

                    $subtotal['mao'] += $linha['total_mao_de_obra'];
                    $subtotal['mat'] += $linha['total_materiais'];
                    $subtotal['equip'] += $linha['total_equipamentos'];
                    $subtotal['verba'] += $linha['total_verbas'];
                    ?>
                    <tr>
                        <td><?= $linha['referencia'] ?></td>
                        <td class="desc"><?= $linha['descricao'] ?></td>
                        <td><?= $linha['unidade'] ?></td>
                        <td><?= number_format($linha['quantidade_orcada'], 2, ',', '.') ?></td>
                        <td><?= number_format($linha['total_mao_de_obra'], 2, ',', '.') ?></td>
                        <td><?= number_format($linha['total_materiais'], 2, ',', '.') ?></td>
                        <td><?= number_format($linha['total_equipamentos'], 2, ',', '.') ?></td>
                        <td><?= number_format($linha['total_verbas'], 2, ',', '.') ?></td>
                    </tr>
                <?php $grupoAnterior = $grupoAtual;
                endforeach; ?>
                <?php if (!empty($grupoAnterior)): ?>
                    <tr style="background:#f2f2f2; font-weight:bold">
                        <td colspan="4">Total <?= $grupoAnterior ?></td>
                        <td><?= number_format($subtotal['mao'], 2, ',', '.') ?></td>
                        <td><?= number_format($subtotal['mat'], 2, ',', '.') ?></td>
                        <td><?= number_format($subtotal['equip'], 2, ',', '.') ?></td>
                        <td><?= number_format($subtotal['verba'], 2, ',', '.') ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>